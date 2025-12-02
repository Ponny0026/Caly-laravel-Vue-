<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Chart of Account Configuration
        Schema::create('atk_ManagementControl_ChartOfAccountConfiguration', function (Blueprint $table) {
            $table->integer('Level')->nullable();
            $table->integer('CodeLength')->nullable();
            $table->integer('AccountLength')->nullable();
            $table->integer('Parent')->nullable();
            $table->string('Description', 50)->nullable();
            $table->comment('configurazione sulla struttura del piano dei conti i livelli sono 0=base, poi da 1 a "n"');
        });

        // Chart of Account Reclassification
        Schema::create('atk_ManagementControl_ChartOfAccountReclassification', function (Blueprint $table) {
            $table->string('ReclassifiedAccount', 16)->nullable();
            $table->string('OriginalAccount', 16)->nullable();
            $table->index('ReclassifiedAccount', 'ReclassifiedAccount');
            $table->index('OriginalAccount', 'OriginalAccount');
            $table->comment('tabella di riclassificazione');
        });

        // Chart of Accounts
        Schema::create('atk_ManagementControl_ChartOfAccounts', function (Blueprint $table) {
            $table->string('Account', 16)->primary();
            $table->string('Description', 64)->default('');
            $table->integer('DebitCreditSign')->nullable();
            $table->string('Ledger', 16)->nullable();
            $table->boolean('Disabled')->default(0);
            $table->comment('piano dei conti');
        });

        // Chart of Accounts Reclassified
        Schema::create('atk_ManagementControl_ChartOfAccountsReclassified', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Account', 16);
            $table->string('Description', 64)->default('');
            $table->integer('DebitCreditSign')->nullable();
            $table->string('Ledger', 16)->nullable();
            $table->boolean('Disabled')->default(0);
            $table->integer('Order')->default(-1);
            $table->integer('LabelId')->default(-1);
            $table->unique('Account');
            $table->comment('piano dei conti riclassificato');
        });

        // Chart of Accounts Reclassified Labels
        Schema::create('atk_ManagementControl_ChartOfAccountsReclassifiedLabels', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Name', 30)->nullable();
            $table->string('Description', 200)->nullable();
            $table->string('Ledger', 16)->nullable();
            $table->integer('Order')->default(-1);
            $table->unique(['Name', 'Ledger'], 'Name');
        });

        // Journal Entries
        Schema::create('atk_ManagementControl_JournalEntries', function (Blueprint $table) {
            $table->integer('JournalEntryId')->primary();
            $table->string('AccTpl', 8)->default('');
            $table->dateTime('PostingDate')->nullable();
            $table->string('RefNo', 10)->default('');
            $table->dateTime('DocumentDate')->nullable();
            $table->string('DocNo', 20)->default('');
            $table->float('TotalAmount')->default(0);
            $table->integer('CodeType')->nullable();
            $table->string('Currency', 8)->default('');
            $table->integer('TransactionType')->nullable();
            $table->integer('Nature')->nullable();
            $table->comment('Tabella di appoggio per il libro giornale');
        });

        // Journal Entries GL Detail
        Schema::create('atk_ManagementControl_JournalEntriesGLDetail', function (Blueprint $table) {
            $table->integer('JournalEntryId');
            $table->smallInteger('Line');
            $table->string('AccRsn', 8)->default('');
            $table->dateTime('PostingDate')->nullable();
            $table->dateTime('AccrualDate')->nullable();
            $table->integer('CodeType')->nullable();
            $table->string('Account', 16)->default('');
            $table->integer('AmountType')->nullable();
            $table->integer('CustSuppType')->nullable();
            $table->string('CustSupp', 12)->default('');
            $table->integer('DebitCreditSign')->nullable();
            $table->float('Amount')->default(0);
            $table->float('FiscalAmount')->default(0);
            $table->text('Notes')->nullable();
            $table->primary(['JournalEntryId', 'Line']);
            $table->comment('tabella di appoggio per il dettaglio (righe) dei JE');
        });

        // Ledgers
        Schema::create('atk_ManagementControl_Ledgers', function (Blueprint $table) {
            $table->string('Ledger', 50)->primary();
            $table->integer('Nature')->nullable();
            $table->comment('elenco Ledgers');
        });

        // Valid Account Templates
        Schema::create('atk_ManagementControl_ValidAccTpls', function (Blueprint $table) {
            $table->string('AccTpl', 8)->primary();
            $table->comment('elenco degli AcctTpl validi');
        });

        // Enums
        Schema::create('atk_ManagementControl_enums', function (Blueprint $table) {
            $table->integer('Enum')->primary();
            $table->string('Description', 50)->nullable();
            $table->comment('enumerativi');
        });

        // CDG Accounts Values
        Schema::create('atk_cdg_AccountsValues', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('ChartOfAccountId');
            $table->date('AccountValueDate');
            $table->float('AccountValue')->default(0);
            $table->string('Note', 500)->default('');
            $table->timestamp('date_add')->useCurrent();
            $table->timestamp('date_upd')->useCurrent()->useCurrentOnUpdate();
            $table->index('ChartOfAccountId', 'ChartOfAccountId');
            $table->comment('valorizzazione (saldi) dei conti per il piano dei conti');
        });

        // CDG Chart of Accounts
        Schema::create('atk_cdg_ChartOfAccounts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('Level');
            $table->string('Ledger', 2);
            $table->string('Account', 20);
            $table->string('AccountName', 100);
            $table->string('AccountParent', 20);
            $table->string('Note', 500);
            $table->boolean('Disabled')->default(0);
            $table->timestamp('date_add')->useCurrent();
            $table->timestamp('date_upd')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['Ledger', 'Account', 'AccountName'], 'Ledger_Account_AccountName');
            $table->comment('Piano dei conti per la gestione CDG');
        });

        // CDG Ledgers
        Schema::create('atk_cdg_Ledgers', function (Blueprint $table) {
            $table->string('Ledger', 2)->primary();
            $table->string('Description', 50);
            $table->timestamp('date_add')->useCurrent();
            $table->timestamp('date_upd')->useCurrent()->useCurrentOnUpdate();
            $table->comment('tabella dei Ledgers per il Controllo di Gestione');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atk_cdg_Ledgers');
        Schema::dropIfExists('atk_cdg_ChartOfAccounts');
        Schema::dropIfExists('atk_cdg_AccountsValues');
        Schema::dropIfExists('atk_ManagementControl_enums');
        Schema::dropIfExists('atk_ManagementControl_ValidAccTpls');
        Schema::dropIfExists('atk_ManagementControl_Ledgers');
        Schema::dropIfExists('atk_ManagementControl_JournalEntriesGLDetail');
        Schema::dropIfExists('atk_ManagementControl_JournalEntries');
        Schema::dropIfExists('atk_ManagementControl_ChartOfAccountsReclassifiedLabels');
        Schema::dropIfExists('atk_ManagementControl_ChartOfAccountsReclassified');
        Schema::dropIfExists('atk_ManagementControl_ChartOfAccounts');
        Schema::dropIfExists('atk_ManagementControl_ChartOfAccountReclassification');
        Schema::dropIfExists('atk_ManagementControl_ChartOfAccountConfiguration');
    }
};
