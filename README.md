# Installation

```Bash
cd /var/www/html/<folder-name>
php artisan db:wipe --force

# Run the migrations
php artisan migrate

# Check that all tables have been created
php artisan db:show

mysql -u <your-user> -p'your-db-password' calypso < backup_db/Caly300_data.sql
php artisan tinker
```
```php
// Manager  
App\Models\User::where('email', 'admin@admin.it')->update(['password' => Hash::make('admin')]);
// Check that the update was successful
App\Models\User::select('email', 'name')->get();
exit
```
```bash
npm run install
```

# Adding a new menu item (dashboard + menu)
The modular structure provides for the management of the menu item in the Dashboard via the file:
```Bash
resources/js/Modules/ManagementControl/ManagementControl.vue
```

Routes must be defined at the module level:
```Bash
routes/web/ManagementControl/module.php
```

API routes are also at the module level:
```Bash
routes/api/ManagementControl/api.php
```

The import in Dashboard.vue is set in
```Bash
resources/js/Components/Dashboard.vue
```

import:
```js
import NomeModulo from '../Modules/NomeModulo/NomeModulo.vue';
```

in the grid:
```js
<div class="col-12 sm:col-12 md:col-6 lg:col-4">
  <NomeModulo />
</div>
```

The blade entrypoint is located in
```Bash
resources/views/ManagementControl/chartOfAccountReclassified/index.blade.php
```

The definition of the side menu items is located in:
```Bash
resources/js/Components/Sidebar.vue
```

# Vue Components
The current Vue components are:
```Bash
resources/js/Components/ManagementControl/ManagementControlApp.vue
resources/js/Components/ManagementControl/ChartOfAccountReclassified/App.vue
```

# Controllers
The main controller is located in
```Bash
app/Http/Controllers/ManagementControl/ChartOfAccountReclassifiedController.php
```

# Models
Currently there are no models for the module


# Database
The current database structure (to be reviewed and kept only as a basic reference) is as follows
Currently the structure mirrors that of Mago (Zucchetti), but it must be revised to be able to manage any data coming from any ERP

## Definition tables (from the ERP)

- atk_ManagementControl_ChartOfAccounts
  chart of accounts table:
	- Account: account number
	  --> required
	- Description: account description
	  --> required
	- DebitCreditSign: sign (enumerative)
	  --> not required
	- Ledger: account type
	  --> required
	- Disabled: default=0
	  --> required
  
- atk_ManagementControl_Ledgers
  table of account types (Ledgers)
	- Ledger: Ledger code (e.g.: 00, 01, 02, etc)
	  --> required
	- Nature: account nature (enumerative)
	  --> can be integrated with the description without using the enumerative
  
- atk_ManagementControl_enums
  table of enumeratives in use
	- Enum: enumerative value
	- Description: description of the enumerative (e.g.: 3014659 = Costs)
	  --> not required if descriptions are integrated into the tables with enumeratives
  
- atk_ManagementControl_JournalEntries
  journal entry headers table - only the necessary fields are listed here
	- JournalEntryId: unique journal entry ID
	  --> required if detail is used
	- AccTpl: Accounting template
	  --> required to identify the types of entry
	- PostingDate: posting date
	  --> required
	- DocumentDate: document date
	  --> required
	- TotalAmount: total accounting value
	  --> required
	- Currency: currency
	  --> required
  
- atk_ManagementControl_JournalEntriesGLDetail
  journal entry detail table - only the necessary fields are listed here
	- JournalEntryId: unique journal entry ID
	  --> required to link atk_ManagementControl_JournalEntries
	- Line: line number for the specific JournalEntryId
	  --> required
	- AccRsn: journal entry reason
	  --> required
	- PostingDate: posting date
	  --> required
	- Account: linked account from the chart of accounts
	  --> required
	- DebitCreditSign: indicates whether Debit or Credit for the account (enumerative)
	  --> required
	- Amount: line value (same currency as the header)
	  --> required
	- Notes: line notes
	  --> useful but not required
  
- atk_ManagementControl_ValidAccTpls
  table with the list of accounting templates to consider
	- AccTpl: Accounting template
	  --> required

## Reclassification tables
These are the tables currently used for reclassification management

* atk_ManagementControl_ChartOfAccountConfiguration
  configuration on the structure of the chart of accounts, levels are 0=base, then from 1 to "n"
	* Level: level
	* CodeLength: level length
	* AccountLength: account length up to the specific level
	* Parent: indicates the parent level, if base (Level=0) then Parent is -1
	* Description: level description
  
* atk_ManagementControl_ChartOfAccountsReclassifiedLabels
  labels for the reclassified chart of accounts
	* id: unique autoincrement PK
	* Name: name of the group
	* Description: group description
	* Ledger: account type (keeps the same Ledgers as the original chart of accounts)
	* Order: indicates the order in management and reporting
  
* atk_ManagementControl_ChartOfAccountsReclassified
  reclassified chart of accounts
	* id: unique autoincrement PK
	* Account: reclassified account code
	* Description: reclassified account description
	* DebitCreditSign: sign - not used
	* Ledger: account type (keeps the same Ledgers as the original chart of accounts)
	* Disabled: default=0
	* Order: indicates the order in management and reporting within the group
	* LabelId: id of the label associated with the reclassification group
	  (table atk_ManagementControl_ChartOfAccountsReclassifiedLabels)
  
* atk_ManagementControl_ChartOfAccountReclassification
  reclassification table that associates one or more accounts from the original chart of accounts to a specific reclassified account
	* ReclassifiedAccount: reclassified account (atk_ManagementControl_ChartOfAccountsReclassified)
	* OriginalAccount: original account (atk_ManagementControl_ChartOfAccounts)


With this table structure, it is therefore possible to generate grouping sections (labels) defined among the various Ledgers and sortable among themselves.
For each grouping section (label) it is possible to create one or more custom accounts that will always have the same Ledger as the section.

For each individual account created, it is possible to associate one or more accounts from the original chart of accounts, provided they are of the same Ledger.

In this way, you can have a new custom account that will group all the associated original accounts (sum/subtraction based on debit/credit)
