<template>
	<div class="page-container">
	  
		<!-- Titolo principale della pagina -->
		<div class="page-header">
		  <h1>Riclassificazione Piano dei Conti</h1>
		  <button class="atk-ai-btn" @click="showAtkAi = true">Atk-AI</button>
		</div>
		
		<!-- Modale Atk-AI -->
		<Atk v-model:visible="showAtkAi" />


		<!-- Messaggio di errore se le tabelle non esistono -->
		<div v-if="!tables_exists" class="alert alert-danger mt-3">
			ATTENZIONE! Una o più tabelle relative al Controllo di Gestione non sono presenti o non sono valide. Contattare l'assistenza tecnica.
		</div>

    	<!-- Wrapper delle aree, nascosto se manca una tabella -->
    	<div v-if="tables_exists" class="content-wrapper">
			
      		<!-- Area sinistra  - PIANO DEI CONTI ORIIGINALE =========================================================================================== -->
      		<div class="left-area">
				  
        		<h2>Piano dei conti originale</h2>

        		<!-- Filtro per Ledger -->
				<div class="filters mb-3">
					<label for="ledger-filter">Filtra per Ledger:</label>
					<Dropdown
						id="ledger-filter"
						v-model="selectedLedger"
						:options="ledgerOptions"
						optionLabel="label"
						optionValue="value"
						placeholder="Tutti i Ledger"
						class="w-100"
					/>
				</div>

		        <!-- Campo di ricerca globale -->
		        <div class="mb-3">
					<InputText 
			            v-model="globalFilter" 
			            placeholder="Cerca..." 
			            class="w-100" 
					/>
		        </div>

        		<!-- Mostra il DataTable del PIANO DEI CONTI ORIGINALE -->
        		<DataTable
					:value="finalFilteredData"
					:loading="loading"
					responsiveLayout="scroll"
					paginator
					:rows="10"
					:rowsPerPageOptions="[10, 20, 50, 100]"
					:dataKey="'Account'"
					:rowClass="rowClass"
					@page="onPageChange" 
    				ref="datatable"
		        >
          
          			<!-- Checkbox Globale -->
					<template #header>
					  <div class="header-row">
					    <!-- Checkbox "Seleziona tutto" con label -->
					    <div class="header-checkbox">
					      <input
					        type="checkbox"
					        v-model="selectAllVisible"
					        @change="toggleSelectAllVisible"
					      />
					      <label>Seleziona Tutto</label>
					    </div>
					
					    <!-- Contatore e Bottone -->
					    <div class="header-actions">
					      <div class="selected-counter">
					        <span v-if="selectedAccounts.length > 0" @click="resetSelections" class="clickable-text">Azzera selezioni</span>
							<span v-if="selectedAccounts.length > 0"> | </span>
							<span v-if="selectedAccounts.length > 0" @click="toggleShowSelected" class="clickable-text">
							    {{ showOnlySelected ? 'Mostra tutto' : 'Mostra solo selezionati' }}
							</span>
							<span v-if="selectedAccounts.length > 0"> | </span>
							<span>Selezionati: {{ selectedAccounts.length }}</span>
					      </div>
					      <button
					        class="btn-send-account"
					        :class="{ 'disabled': selectedAccounts.length === 0 }"
					        :disabled="selectedAccounts.length === 0"
					        @click="onSendSelectedAccounts"
					      >
					        <i class="bi bi-arrow-right-circle"></i>
					      </button>
					    </div>
					  </div>
					</template>









				
				      <!-- Colonna Checkbox Individuale -->
				      <Column>
				        <template #body="slotProps">
				          <input
				            type="checkbox"
				            :value="slotProps.data.Account"
				            v-model="selectedAccounts"
				            @change="onAccountSelectionChange"
				          />
				        </template>
				      </Column>
          
	          		<!-- Colonna Conto -->
	          		<Column field="Account" header="Conto" sortable />
	
	          		<!-- Colonna Descrizione -->
	          		<Column field="Description" header="Descrizione" sortable />
	
	          		<!-- Colonna LedgerView -->
	          		<Column field="LedgerView" header="Ledger" sortable />
          		
        		</DataTable>

        		<!-- Messaggio per indicare che non ci sono dati -->
        		<div v-if="filteredData.length === 0" class="alert alert-info mt-3">
          			Nessun dato disponibile per la visualizzazione.
        		</div>
      		</div>

      		<!-- Area destra - PIANO DEI CONTI RICLASSIFICATO ====================================================================================================== -->
			<div class="right-area">
                <!-- Tabs per la selezione tra Ricavi e Costi -->
				<div class="tabs">
				    <button 
				        :class="{ 'active-tab': selectedTab === '07' }"
				        @click="selectedTab = '07'"
				    >
				        Ricavi
				    </button>
				    <button 
				        :class="{ 'active-tab': selectedTab === '06' }"
				        @click="selectedTab = '06'"
				    >
				        Costi
				    </button>
				</div>
				
				<!-- Titolo dinamico in base alla TAB selezionata -->
				<h2>Piano dei Conti Riclassificato - {{ selectedTab === '07' ? 'Ricavi' : 'Costi' }}</h2>


                <button @click="openCreateSectionModal" class="btn btn-success mb-3">
                    Crea nuova sezione [+]
                </button>

                <draggable
				    v-model="tempReclassifiedLabels"
				    group="labels"
				    :item-key="id"
				    @start="onDragStart"
				    @end="onDragEnd"
				    ghost-class="drag-placeholder"
    				drag-class="dragging-item"
    				@change="onDragChange"
				>

                    <template #item="slotProps">
                        <div class="card" :key="`${slotProps.element.id}-${slotProps.element.Accounts?.length || 0}`">
                            <div class="card-header">
								
                                <div class="drag-handle">
                                    <i class="bi bi-grip-vertical"></i>
                                </div>
                                
                                <div class="section-info">
                                    <h5>{{ slotProps.element.Name }}</h5>
                                    <p class="text-muted">{{ slotProps.element.Description }}</p>
                                </div>
                                
                                <div class="ledger-and-actions d-flex align-items-center">
                                
                                	<span v-if="slotProps.element.Ledger" class="me-3 text-muted">
							            {{ `${slotProps.element.LedgerDescription || 'Descrizione non disponibile'}` }}
							        </span>
                                
                                </div>
                                
                                <div class="action-buttons">
                                    <button
                                        @click="editSection(slotProps.element)"
                                        class="btn btn-warning btn-sm me-2"
                                        title="Modifica"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button
									    @click="deleteSection(slotProps.element)"
									    class="btn btn-danger btn-sm"
									    title="Elimina"
									>
									    <i class="bi bi-trash"></i>
									</button>
                                </div>
	                                
                                
                            </div>

                            <!-- Corpo della card -->
							<div class="card-body">
								
								<!-- Bottone Crea Conto Riclassificato -->
							    <div class="d-flex justify-content-end">
							        <button
							            @click="openCreateAccountModal(slotProps.element)"
							            class="btn btn-success btn-sm"
							        >
							            Crea Conto Riclassificato [+]
							        </button>
							    </div>
								
							    <table 
							    	v-if="slotProps.element.Accounts && slotProps.element.Accounts.length > 0"
    								class="table table-striped mb-3"
							    >
							        <tbody>
							            <tr 
							            	v-for="(account, index) in slotProps.element.Accounts" 
							            	:key="`${slotProps.element.id}-${index}`"
						            	>
							                <td>{{ account.Account }}</td>
							                <td>{{ account.Description }}</td>
							                <td>Associati: {{ associatedAccountsCounts[account.Account] || 0 }}</td>
							                <td class="text-end">
												
												<button
													v-if="associatedAccountsCounts[account.Account] > 0"
												    @click="openViewAssociatedAccountsModal(account)"
												    class="btn btn-info btn-sm me-2"
												    title="Visualizza conti associati"
												>
												    <i class="bi bi-eye"></i>
												</button>
												
												<!-- Bottone Modifica -->
											    <button
											        @click="openEditAccountModal(account, slotProps.element.id)"
											        class="btn btn-warning btn-sm me-2"
											        title="Modifica"
											    >
											        <i class="bi bi-pencil"></i>
											    </button>
												<button
													@click="confirmDeleteAccount(account)"
													class="btn btn-danger btn-sm"
													title="Elimina"
												>
													<i class="bi bi-trash"></i>
												</button>
											</td>
							            </tr>
							        </tbody>
							    </table>
							    <p v-else class="text-muted">Nessun conto riclassificato</p>
							</div>
                            
                        </div>
                    </template>
                </draggable>

                <div v-if="reclassifiedLabels.length === 0" class="alert alert-info">
                    Nessuna sezione riclassificata disponibile.
                </div>


				<!-- modale per creazione nuova sezione -->
                <Dialog
                    v-model:visible="showCreateSectionModal"
                    :header="editMode ? 'Modifica sezione' : 'Crea nuova sezione'"
                    :modal="true"
                    :closable="false"
                    class="dialog-wide"
                    :style="{ width: '60% !important', maxWidth: '800px' }"
                >
                    <div>
						<!-- nome sezione -->
                        <div class="mb-3">
                            <label for="section-name">Nome sezione</label>
                            <input
                                id="section-name"
                                v-model="newSection.name"
                                type="text"
                                class="form-control"
                                placeholder="Inserisci il nome della sezione"
                            />
                        </div>

						<!-- descrizione sezione -->
                        <div class="mb-3">
                            <label for="section-description">Descrizione</label>
                            <textarea
                                id="section-description"
                                v-model="newSection.description"
                                class="form-control"
                                placeholder="Inserisci la descrizione della sezione"
                            ></textarea>
                        </div>
                        
                        <!-- Ledger automatico basato sulla TAB attiva -->
						<div class="mb-3">
						    <label for="section-ledger">Ledger</label>
						    <input
						        type="text"
						        class="form-control"
						        :value="selectedTab === '07' ? 'Ricavi' : 'Costi'"
						        disabled
						    />
						    <!-- Campo nascosto per passare il codice corretto -->
						    <input type="hidden" v-model="newSection.ledger" />
						</div>

						<!-- bottoni annulla e salva -->
                        <div class="d-flex justify-content-end mt-3">
                            <button @click="closeCreateSectionModal" class="btn btn-secondary me-2">
                                Annulla
                            </button>
                            <button @click="saveSection" class="btn btn-primary">Salva</button>
                        </div>
                        
                    </div>
                </Dialog>
                
                <!-- modale per la creazione di un conto riclassifictao associato alla sezione -->
                <Dialog
				    v-model:visible="showCreateAccountModal"
				    :header="isEditMode ? 'Modifica Conto Riclassificato' : 'Crea Conto Riclassificato'"
				    modal
				    closable
				    class="dialog-wide"
				    :style="{ width: '60% !important', maxWidth: '800px' }"
				>
				    <div>
						
				        <!-- Numero di conto riclassificato -->
				        <div class="mb-3">
				            <label for="account-number">Numero di Conto</label>
				            <input
				                id="account-number"
				                v-model="newAccount.Account"
				                type="text"
				                class="form-control"
				                maxlength="16"
				                placeholder="Inserisci il numero di conto"
				            />
				            <input
							    type="hidden"
							    v-model="newAccount.id"
							/>
				        </div>
				
				        <!-- Descrizione conto riclassificato -->
				        <div class="mb-3">
				            <label for="account-description">Descrizione</label>
				            <input
				                id="account-description"
				                v-model="newAccount.Description"
				                type="text"
				                class="form-control"
				                maxlength="64"
				                placeholder="Inserisci la descrizione del conto"
				            />
				        </div>
				
				        <!-- Ledger (preso dalla sezione di appartenenza) -->
						<div class="mb-3">
						    <label for="ledger">Ledger</label>
						    <input
						        id="ledger"
						        v-model="newAccount.Ledger"
						        type="text"
						        class="form-control"
						        :value="formatLedger(newAccount.Ledger)"
						        disabled
						    />
						</div>
				
				        <!-- Bottoni -->
				        <div class="d-flex justify-content-end mt-3">
				            <button @click="closeCreateAccountModal" class="btn btn-secondary me-2">Annulla</button>
				            <button @click="saveAccount" class="btn btn-primary">Salva</button>
				        </div>
				    </div>
				</Dialog>
				
				<!-- modale per visualizzare i conti originali associati ad uno specifico conto riclassificato -->
				<Dialog
				    v-model:visible="showAssociatedAccountsModal"
				    :header="`${selectedReclassifiedAccount?.Account || ''} - ${selectedReclassifiedAccount?.Description || ''} ([${selectedReclassifiedAccount?.Ledger || ''}] Costi)`"
				    modal
				    closable
				    class="associated-accounts-dialog fixed-size"
    				:style="{ width: '80%', maxWidth: '800px', height: '80vh', background: '#2a323d' }"
				>
					<!-- tabella con elenco dei conti associati -->
				    <div class="associated-accounts-table-container">
				        <template v-if="associatedAccounts.length > 0">
				            <table class="table table-striped">
				                <thead>
				                    <tr>
				                        <th>Conto</th>
				                        <th>Descrizione</th>
				                        <th>Ledger</th>
				                        <th>&nbsp;</th>
				                    </tr>
				                </thead>
				                <tbody>
				                    <tr v-for="(account, index) in associatedAccounts" :key="index">
				                        <td>{{ account.Account }}</td>
				                        <td>{{ account.Description }}</td>
				                        <td>{{ account.LedgerDescription }}</td>
				                        <td class="text-center">
								            <button 
								                @click="removeAssociation(account.Account)" 
								                class="btn btn-danger btn-sm"
								                title="Rimuovi conto associato"
								            >
								                <i class="bi bi-arrow-left-circle"></i>
								            </button>
								        </td>
				                    </tr>
				                </tbody>
				            </table>
				        </template>
				        <template v-else>
				            <div class="no-accounts-message">
				                Nessun conto associato
				            </div>
				        </template>
				    </div>
				</Dialog>
				

				<!-- modale di associazione conti originali con conto siclassificato -->
				<Dialog
				    v-model:visible="showLedgerValidationModal"
				    :header="ledgerValidationError ? 'Errore' : 'Associa Conti a Sezione'"
				    modal
				    class="ledger-validation-modal"
				    :style="{ width: '80%', height: '80vh', background: '#2a323d' }"
				>
					
					<!-- ledger dei conti originali selezionati non coerenti tra loro -->
				    <div v-if="ledgerValidationError">
				        <div class="alert alert-danger">
				            <strong>Errore:</strong> I conti selezionati appartengono a Ledger diversi. È necessario che siano tutti dello stesso Ledger.
				        </div>
				        <div class="d-flex justify-content-end mt-3">
				            <button @click="showLedgerValidationModal = false" class="btn btn-secondary">
				                Chiudi
				            </button>
				        </div>
				    </div>
				
				    <div v-else>
				        <p>
				            Tutti i conti selezionati verranno associati a una sezione e a un conto riclassificato. Seleziona la sezione di destinazione.
				        </p>
				
						<!-- messaggio di errore per nessuna sezione compatibile disponibile -->
				        <div v-if="availableSections.length === 0">
				            <div class="alert alert-warning">
				                <strong>Attenzione:</strong> Non ci sono sezioni disponibili per il Ledger selezionato. Chiudere la modale e creare una sezione compatibile.
				            </div>
				            <div class="d-flex justify-content-end mt-3">
				                <button @click="showLedgerValidationModal = false" class="btn btn-secondary">
				                    Chiudi
				                </button>
				            </div>
				        </div>
				
				        <div v-else>
				            <!-- Dropdown Sezione -->
				            <div class="mb-3">
				                <label for="section-select">Seleziona la Sezione</label>
				                <Dropdown 
				                    id="section-select"
				                    v-model="selectedSection"
				                    :options="availableSections"
				                    optionLabel="label"
				                    optionValue="value" 
				                    placeholder="Seleziona una sezione"
				                    filter
				                    class="w-100"
				                    @change="onSectionChange"
				                />
				            </div>
				
				            <!-- Dropdown Conto Riclassificato -->
				            <div class="mb-3">
				                <label for="account-select">Seleziona il Conto Riclassificato</label>
				                <Dropdown 
				                    id="account-select"
				                    v-model="selectedReclassifiedAccountForAssociation"
				                    :options="reclassifiedAccounts || []"
				                    optionLabel="label"
				                    optionValue="value"
				                    placeholder="Seleziona un conto riclassificato"
				                    class="w-100"
				                    :disabled="reclassifiedAccounts.length === 0"
				                    @change="event => onReclassifiedAccountSelected(event.value)"
				                />
				            </div>
				
							<!-- bottoni -->
				            <div class="d-flex justify-content-end mt-3">
				                <button @click="showLedgerValidationModal = false" class="btn btn-secondary me-2">
				                    Chiudi
				                </button>
				                <button class="btn btn-primary" :disabled="!selectedReclassifiedAccountForAssociation || selectedAccounts.length === 0" @click="confirmAssociation">
								    Associa Conti
								</button>
				            </div>
				            
				        </div>
				    </div>
				</Dialog>
				
				<!-- Modale per la conferma associazione conti originale a riclassificato -->				
				<Dialog
					  v-model:visible="showConfirmAssociationModal"
					  header="Conferma Associazione"
					  modal
					  class="confirm-association-modal"
					  :style="{ width: '50%', background: '#2a323d' }"
					>
					  <div>
					  
					    <p>
					      Sei sicuro di voler associare <strong>{{ selectedAccounts.length }}</strong> conti originali
					      al conto <strong>{{ selectedReclassifiedAccountForAssociation }}</strong> nella sezione
					      selezionata?
					    </p>
					
					    <div class="d-flex justify-content-end mt-3">
					      <button @click="showConfirmAssociationModal = false" class="btn btn-secondary">
					        No
					      </button>
					      <button @click="associateAccounts" class="btn btn-primary" :disabled="associationLoading">
					        Sì
					      </button>
					    </div>
					    
					  </div>
					</Dialog>



				
				

                
                
            </div>

    	</div><!-- fine wrapper delle aree -->
  	</div><!-- fine page container -->
</template>

<script>
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Dropdown from 'primevue/dropdown';
import Draggable from 'vuedraggable';
import Dialog from 'primevue/dialog';
import axios from 'axios';


export default {
	
	components: {
    	DataTable,
    	Column,
    	InputText,
    	Dropdown,
    	Draggable,
    	Dialog,
    	Atk,
  	},
  	
  	data() {
    	return {
      		chart_of_accounts_list: [], 				// Dati del DataTable
      		loading: true, 								// Stato di caricamento
      		tables_exists: false, 						// Stato delle tabelle
      		globalFilter: '', 							// Filtro globale per la ricerca
      		selectedLedger: null, 						// Ledger selezionato
      		ledgerOptions: [], 							// Opzioni del filtro Ledger
      		reclassifiedLabels: [], 					// Dati delle Etichette Riclassificate
      		loadingLabels: true, 						// Stato di caricamento (Etichette Riclassificate)
      		showCreateSectionModal: false, 				// Stato della modale
      		newSection: { name: '', description: '', ledger: '' }, 	// Dati della nuova sezione
      		ledgers: [], 								// Lista dei ledger disponibili
      		editMode: false,							// Modalità di editing della form
      		editingSection: null, 						// Sezione attualmente in modifica
      		draggableKey: Date.now(), 					// Chiave dinamica per forzare il rendering
      		selectedTab: '07', // Default su Ricavi (07)
      		tempReclassifiedLabels: [], 
      		 // Dati per la creazione di conti riclassificati
      		showCreateAccountModal: false,
        	newAccount: { Account: '', Description: '', Ledger: '', LabelId: null },
        	ledgerReclassifiedOptions: [],
        	showAssociatedAccountsModal: false, 		// Stato della modale
        	selectedReclassifiedAccount: null,  		// Dati del conto riclassificato selezionato
        	associatedAccounts: [],             		// Elenco dei conti associati
        	associatedAccountsCounts: {},				// conteggio conti originali associati ai conti riclassificati
        	selectedAccounts: [], 						// Conti selezionati
      		selectAllVisible: false, 					// Checkbox globale
      		visibleAccounts: [], 						// Array delle righe attualmente visibili nella pagina
      		
      		showLedgerValidationModal: false, 			// Controlla la visibilità della modale
			ledgerValidationError: false, 				// Indica se i Ledger sono incoerenti
			availableSections: [], 						// Sezioni compatibili per il ledger selezionato
	        selectedSection: null, 						// Sezione selezionata
	        availableReclassifiedAccounts: [], 			// Conti riclassificati della sezione
	        selectedReclassifiedAccountForAssociation: null, 			// Conto riclassificato selezionato
	        reclassifiedAccounts: [],  // Inizializzato come array vuoto
	        
	        showConfirmAssociationModal: false, // Stato per la modale di conferma
    		associationLoading: false, // Stato di caricamento
    		
    		showOnlySelected: false,
    		
    		showAtkAi: false, // Controlla la visibilità della modale Atk-AI
	        
    	};
  	},
  	
  	computed: {
    	// Dati filtrati per il DataTable
    	filteredData() {
      		let data = this.chart_of_accounts_list;

      		// Filtra per Ledger
      		if (this.selectedLedger) {
        		data = data.filter(row => row.Ledger === this.selectedLedger);
      		}

      		// Filtra per testo globale
      		if (this.globalFilter) {
        		const filter = this.globalFilter.toLowerCase();
        		data = data.filter((row) =>
          			Object.values(row).some(
            			(value) => value && value.toString().toLowerCase().includes(filter)
          			)
        		);
      		}

      		return data;
    	},
    	
    	filteredReclassifiedLabels() {
	        return this.reclassifiedLabels.filter(label => label.Ledger === this.selectedTab);
	    },
    	
    	finalFilteredData() {
	        let baseData = this.filteredData; // Mantiene i filtri esistenti
	        
	        if (this.showOnlySelected) {
	            return baseData.filter(account => this.selectedAccounts.includes(account.Account));
	        }
	        
	        return baseData;
	    },
  	},
  	
  	methods: {
		  
		debugNewSection() {
	        //console.log("Stato di newSection:", this.newSection);
	    },
	    
	    onAccountSelectionChange() {
		  //console.log("✅ Conti originali selezionati aggiornati:", this.selectedAccounts);
		},

		// Assegna direttamente l'oggetto invece di solo il valore
		onReclassifiedAccountSelected(event) {
		    this.selectedReclassifiedAccountForAssociation = this.reclassifiedAccounts.find(acc => acc.value === event.value) || event.value;
		},


	    
	    // Mostra la conferma prima dell'associazione
		  confirmAssociation() {
		    if (!this.selectedReclassifiedAccountForAssociation || this.selectedAccounts.length === 0) {
		        return;
		    }
		    this.showConfirmAssociationModal = true;
		},
	    
	    onReclassifiedAccountSelected(account) {
		  this.selectedReclassifiedAccountForAssociation = account;
		},	

	    
	    
	    // Effettua la richiesta API per associare i conti originali
		  async associateAccounts() {
		    this.associationLoading = true;
		    try {
		      const response = await axios.post(
		        "/api/management-control/chart-of-account-reclassified/associate",
		        {
		          originalAccounts: this.selectedAccounts,
		          reclassifiedAccount: this.selectedReclassifiedAccountForAssociation,
		        }
		      );
		
		      if (response.data.status) {
		        this.$emit("showToast", {
		          severityType: "success",
		          titleText: "Successo",
		          bodyText: "Associazione completata con successo.",
		          position: "tr",
		          lenghtLife: 3000,
		        });
		
				// ✅ Usa direttamente i dati restituiti dall'API
		      //this.reclassifiedAccounts = response.data.reclassifiedAccounts || [];
		
		       
		       
		       // **Resetta i dati della modale**
	            this.selectedAccounts = [];
	            this.selectedReclassifiedAccountForAssociation = null;
	            this.selectedSection = null;
	            //this.reclassifiedAccounts = [];
		
		        // Chiudi la modale di associazione
		        this.showLedgerValidationModal = false;
		        
		         // Aggiorna i dati
		       await this.fetchChartOfAccounts();
		       await this.fetchReclassifiedLabels();
		       await this.fetchAssociatedAccountsCounts();
		        
		      } else {
		        throw new Error(response.data.message || "Errore sconosciuto.");
		      }
		    } catch (error) {
		      this.$emit("showToast", {
		        severityType: "error",
		        titleText: "Errore",
		        bodyText: "Impossibile completare l'associazione.",
		        position: "tr",
		        lenghtLife: 3000,
		      });
		    } finally {
		      this.associationLoading = false;
		      this.showConfirmAssociationModal = false;
		    }
		  },
	    
	    
	     // Funzione per aprire la modale di selezione
	    onSendSelectedAccounts() {
	        if (this.selectedAccounts.length === 0) return;
	
	        // Verifica compatibilità ledger e filtra sezioni compatibili
	        this.fetchCompatibleSections();
	    },

		// rimuove l'associazione di un conto originale da un conti riclassificato'
		async removeAssociation(account) {
		    try {
		        const response = await axios.delete(`/api/management-control/chart-of-account-reclassified/remove-association`, {
		            data: { account, reclassifiedAccount: this.selectedReclassifiedAccount.Account }
		        });
		
				//console.log('Risposta API:', response); // DEBUG
		
		        if (response.status === 200) {
		            // Rimuove la riga dalla tabella nella modale
		            this.associatedAccounts = this.associatedAccounts.filter(a => a.Account !== account);
		
		            // Aggiorna le tabelle principali
		            await this.fetchChartOfAccounts();
			        await this.fetchReclassifiedLabels();
			        await this.fetchAssociatedAccountsCounts();
		
		            this.$emit('showToast', {
		                severityType: 'success',
		                titleText: 'Successo',
		                bodyText: 'Conto rimosso con successo.',
		                position: 'tr',
		                lenghtLife: 3000,
		            });
		        } else {
					console.error('Errore: risposta non valida', response);
		            throw new Error('Errore durante la rimozione del conto.');
		        }
		    } catch (error) {
				console.error('Errore Axios:', error.response?.data || error);
		        this.$emit('showToast', {
		            severityType: 'error',
		            titleText: 'Errore',
		            bodyText: error.response?.data?.message || 'Errore durante la rimozione del conto.',
		            position: 'tr',
		            lenghtLife: 3000,
		        });
		    }
		},


		// Recupera il Ledger associato ai conti selezionati
	    getLedger(account) {
	        const selectedAccount = this.chart_of_accounts_list.find(item => item.Account === account);
	        return selectedAccount ? selectedAccount.Ledger : null;
	    },

		// Controlla la compatibilità dei ledger e filtra le sezioni
	    async fetchCompatibleSections() {
	        // Ottiene i ledger unici dai conti selezionati
	        const selectedLedgers = [...new Set(this.selectedAccounts.map(account => this.getLedger(account)))];
	
	        // Se ci sono più ledger, blocca l'operazione e mostra errore
	        if (selectedLedgers.length > 1) {
	            this.ledgerValidationError = true;
	            this.showLedgerValidationModal = true;
	            return;
	        }
	
	        // Determina il ledger comune per tutti i conti
	        const commonLedger = selectedLedgers[0];
	
	        try {
	            // Chiamata API per ottenere SOLO le sezioni con lo stesso ledger e con almeno un conto associato
	            const response = await axios.get(`/api/management-control/chart-of-account-reclassified/labels`, {
	                params: {
	                    ledger: commonLedger,
	                    withAccounts: true, // Assicura che le sezioni abbiano almeno un conto
	                }
	            });
	
	            if (response.data.status) {
	                // Filtra sezioni che hanno almeno un conto e sono del ledger corretto
	                this.availableSections = response.data.data
	                    .filter(label => label.Ledger === commonLedger)
	                    .map(label => ({
	                        label: `${label.Name} - ${label.Description || "Senza descrizione"}`,
	                        value: label.id,
	                    }))
	                    .sort((a, b) => a.Order - b.Order);
	
	                // Se non ci sono sezioni compatibili, mostra errore
	                if (this.availableSections.length === 0) {
	                    this.ledgerValidationError = true;
	                    this.showLedgerValidationModal = true;
	                } else {
	                    this.ledgerValidationError = false;
	                    this.showLedgerValidationModal = true;
	                }
	            } else {
	                throw new Error("Errore nel recupero delle sezioni compatibili.");
	            }
	        } catch (error) {
	            console.error("Errore durante il recupero delle sezioni:", error);
	            this.ledgerValidationError = true;
	            this.showLedgerValidationModal = true;
	        }
	    },
		
		

		// acquisizione conti riclassificati per associazione
		async fetchReclassifiedAccounts() {
		    if (!this.selectedSection) return;
		
		    try {
		        const sectionId = this.selectedSection.value || this.selectedSection;
		        const response = await axios.get(`/api/management-control/chart-of-account-reclassified/accounts`, {
		            params: { labelId: sectionId }
		        });
		
		        if (response.data.status && Array.isArray(response.data.data)) {
		            this.reclassifiedAccounts = response.data.data.map(account => ({
		                label: `${account.Account} - ${account.Description}`,
		                value: account.Account
		            }));
		
		            // 🔴 Controlliamo se il conto selezionato è ancora valido
		            if (this.selectedReclassifiedAccountForAssociation &&
					    !this.reclassifiedAccounts.some(acc => acc.value === this.selectedReclassifiedAccountForAssociation.value)) {
					    this.selectedReclassifiedAccountForAssociation = null;
					} else {
					}

		        } else {
		            this.reclassifiedAccounts = [];
		        }
		    } catch (error) {
		        console.error("❌ Errore durante il recupero dei conti riclassificati:", error);
		        this.reclassifiedAccounts = [];
		    }
		},
    
    	// reset di tutte le selezioni attive
    	resetSelections() {
	        this.selectedAccounts = []; // Resetta le selezioni
	        this.showOnlySelected = false; // Disattiva il filtro "Mostra solo selezionati"
	        this.fetchOriginalAccounts(); // Ricarica la lista dei conti originali
	    },
	    
	    // mostra solo selezionati o tutti
	    toggleShowSelected() {
	        this.showOnlySelected = !this.showOnlySelected;
	    },
    
    
	    // Quando cambia la sezione selezionata, carichiamo i conti riclassificati
	    onSectionChange() {
	        this.fetchReclassifiedAccounts();
	    },

		  
		// Formatta il ledger come [codice] Descrizione
	    formatLedger(ledgerCode) {
	        const ledger = this.ledgers.find((l) => l.Ledger === ledgerCode);
	        return ledger
	            ? `${ledger.LedgerDescription || "Descrizione non disponibile"}`
	            : ledgerCode; // Ritorna solo il codice se la descrizione non è disponibile
	    },
		  
		// Gestione del checkbox globale
	    toggleSelectAllVisible() {
		  if (this.selectAllVisible) {
		    // Aggiungi solo le righe visibili
		    this.selectedAccounts = [
		      ...new Set([...this.selectedAccounts, ...this.visibleAccounts]),
		    ];
		  } else {
		    // Rimuovi solo le righe visibili
		    this.selectedAccounts = this.selectedAccounts.filter(
		      account => !this.visibleAccounts.includes(account)
		    );
		  }
		},
	    
	    // Evento per tracciare i conti visibili nella pagina corrente
	    onPageChange(event) {
		  const first = event.first; // Indice del primo elemento visibile
		  const rows = event.rows; // Numero di righe per pagina
		  this.visibleAccounts = this.filteredData
		    .slice(first, first + rows)
		    .map(item => item.Account);
		
		  // Sincronizza lo stato del checkbox globale
		  this.selectAllVisible =
		    this.visibleAccounts.every(account =>
		      this.selectedAccounts.includes(account)
		    ) && this.visibleAccounts.length > 0;
		},

		
		// inizializza la visualizzazione dei dati per le checkbox
		initializeVisibleAccounts() {
		  const rows = this.$refs.datatable?.$attrs.rows || 10; // Righe per pagina (default 10)
		  if (!this.filteredData.length) return; // Esci se i dati non sono ancora caricati
		
		  this.visibleAccounts = this.filteredData
		    .slice(0, rows)
		    .map(item => item.Account);
		
		  // Sincronizza lo stato del checkbox globale
		  this.selectAllVisible =
		    this.visibleAccounts.every(account =>
		      this.selectedAccounts.includes(account)
		    ) && this.visibleAccounts.length > 0;
		},


		// dimula onpagechange al caricamento
		simulateFirstPageChange() {
		  this.onPageChange({
		    first: 0, // Prima riga visibile
		    rows: this.$refs.datatable.$attrs.rows || 10, // Numero di righe per pagina
		  });
		},


	
	    // Gestione del checkbox individuale
	    toggleSingleSelection(account) {
	      const isSelected = this.selectedAccounts.includes(account);
	      if (isSelected) {
	        this.selectedAccounts = this.selectedAccounts.filter(
	          selected => selected !== account
	        );
	      } else {
	        this.selectedAccounts.push(account);
	      }
	      // Aggiorna lo stato del checkbox globale
	      this.selectAllVisible =
	        this.selectedAccounts.length === this.filteredData.length;
	    },
		  
		// verifica se le tabelle necessarie esitono
    	checkTableExists() {
      		axios
        		.get('/management-control/chart-of-account-reclassified/checkTables')
        		.then((response) => {
          			if (response.data.status) {
            			this.tables_exists = true;
            			this.fetchChartOfAccounts();
             			this.fetchReclassifiedLabels(); // Carica le Etichette Riclassificate
          			} else {
            			this.tables_exists = false;
            			this.chart_of_accounts_list = [];
            			this.$emit('showToast', {
              				severityType: 'error',
              				titleText: 'Errore',
              				bodyText: 'Le tabelle necessarie non esistono.',
              				position: 'tr',
              				lenghtLife: 3000,
            			});
          			}
        		})
        		.catch((error) => {
          			this.$emit('showToast', {
            			severityType: 'error',
            			titleText: 'Errore API',
            			bodyText: error.message,
            			position: 'tr',
            			lenghtLife: 3000,
          			});
          			this.tables_exists = false;
        		});
    	},
    	
    	// acquisisce i dati del piano dei conti originale
    	fetchChartOfAccounts() {
	  		axios
	    		.get('/api/management-control/chart-of-account-reclassified/data')
	    		.then((response) => {
	      			if (response.data.status) {
	        			this.chart_of_accounts_list = response.data.data;
	
	        			// Popola le opzioni del filtro Ledger
	        			const ledgers = [...new Set(this.chart_of_accounts_list.map(row => row.Ledger))];
	        			this.ledgerOptions = [
	          				{ label: 'Tutti i Ledger', value: null },
	          					...ledgers
	            				.filter(ledger => ledger) // Escludi eventuali Ledger nulli
	            				.map(ledger => {
	              					const ledgerDescription = this.chart_of_accounts_list.find(row => row.Ledger === ledger)?.LedgerDescription || 'Descrizione non disponibile';
	              					return {
	                					label: `[${ledger}] ${ledgerDescription}`,
	                					value: ledger,
	              					};
	            				}),
	        			];
	      			} else {
	        			this.chart_of_accounts_list = [];
	        			this.$emit('showToast', {
	          				severityType: 'error',
	          				titleText: 'Errore API',
	          				bodyText: 'Impossibile recuperare i dati della tabella.',
	          				position: 'tr',
	          				lenghtLife: 3000,
	        			});
	      			}
	    		})
	    		.catch((error) => {
	      			this.chart_of_accounts_list = [];
	      			this.$emit('showToast', {
	        			severityType: 'error',
	        			titleText: 'Errore chiamata API',
	        			bodyText: error.message,
	        			position: 'tr',
	        			lenghtLife: 3000,
	      			});
	    		})
	    		.finally(() => {
	      			this.loading = false;
	    		});
		},
		
		/*
		// Recupera le etichette con i conti riclassificati
	   	async fetchReclassifiedLabels() {
	      	try {
	        	const response = await axios.get('/api/management-control/chart-of-account-reclassified/labels');
	        	if (response.data.status) {
	          		this.reclassifiedLabels = response.data.data;
	        	}
	      	} catch (error) {
	        	console.error('Errore durante il recupero delle etichette:', error);
	      	} finally {
	        	this.loadingLabels = false;
	      	}
	    },
		*/
		
		// Recupera le etichette con i conti riclassificati
		async fetchReclassifiedLabels() {
      		try {
        		const response = await axios.get(
          			"/api/management-control/chart-of-account-reclassified/labels-with-accounts"
        		);
        		if (response.data.status) {
          			this.reclassifiedLabels = response.data.data;
          			//console.log("Dati caricati:", this.reclassifiedLabels); // DEBUG
        		}
      		} catch (error) {
        		console.error("Errore durante il recupero delle etichette:", error);
      		} /*finally {
                this.loadingLabels = false;
            }*/
    	},
		
	  	// Apre la modale per modificare una sezione
	  	/*editSection(section) {
			console.log("Sezione in modifica:", section); // Debug
	    	this.editMode = true;
	    	this.editingSection = section; // Salva la sezione in modifica
	    	this.showCreateSectionModal = true;
	    	this.newSection = {
	      		name: section.Name,
	      		description: section.Description,
	      		ledger: section.Ledger || "", // Aggiungi il ledger
	    	}; // Prepopola i dati
	    	console.log("Dati precompilati per la modale:", this.newSection);
	  	},*/
	
	  	// Gestione del toggle delle righe
	  	onRowToggle(event) {
	    	this.expandedRows = event.data;
	  	},
	  	
	  	/*
    	onRowReorder(event) {
	    	// Aggiorna l'ordine locale delle righe
	    	this.reclassifiedLabels = event.value;
	
	    	// Invia l'aggiornamento al backend
	    	axios
	      		.post('/api/management-control/chart-of-account-reclassified/labels/reorder', {
	        		reorderedData: this.reclassifiedLabels.map((item, index) => ({
	          			id: item.id,
	          			newOrder: index + 1,
	        		})),
	      		})
	      		.then((response) => {
	        		if (response.data.status) {
	          			console.log('Ordine aggiornato con successo:', this.reclassifiedLabels); 
	        		} else {
	          			console.error('Errore nell\'aggiornamento:', response.data.message);
	        		}
	      		})
	      		.catch((error) => {
	        		console.error('Errore API:', error.message);
	      		});
	  	},
	  	*/
	  	
	  	onDragStart() {
		    //console.log("🔹 Inizio Drag - Stato attuale:", JSON.parse(JSON.stringify(this.tempReclassifiedLabels)));
		},
	  	
	  	onDragChange(event) {
		    //console.log("🔀 Nuovo ordine ricevuto da draggable:", JSON.parse(JSON.stringify(this.tempReclassifiedLabels)));
		    this.reclassifiedLabels = [...this.tempReclassifiedLabels]; // Forza Vue a riconoscere il cambiamento
		},
	  	
	  	async onDragEnd(event) {
			try {
		        //console.log("🔹 Inizio Drag - Stato attuale:", JSON.parse(JSON.stringify(this.tempReclassifiedLabels)));
		
		        // L'array tempReclassifiedLabels è già aggiornato da draggable
		        //console.log("🔄 Dopo il Drag (output di draggable):", JSON.parse(JSON.stringify(this.tempReclassifiedLabels)));
		
		        // Riassegna i valori `Order`
		        this.tempReclassifiedLabels.forEach((item, index) => {
		            item.Order = index + 1;
		        });
		
		        //console.log("✅ Dopo la riassegnazione dell'ordine:", JSON.parse(JSON.stringify(this.tempReclassifiedLabels)));
		
		        // **Forza Vue a sincronizzare `reclassifiedLabels` con il nuovo ordine**
		        this.reclassifiedLabels = [...this.tempReclassifiedLabels];
		/*
		        console.log("📤 Payload inviato al backend:", JSON.parse(JSON.stringify(this.reclassifiedLabels.map(item => ({
		            id: item.id,
		            newOrder: item.Order
		        })))));
		*/
		        // **Invia i dati al backend**
		        await axios.post("/api/management-control/chart-of-account-reclassified/labels/reorder", {
		            reorderedData: this.reclassifiedLabels.map(item => ({
		                id: item.id,
		                newOrder: item.Order,
		            })),
		        });
		
		        // **Ricarica i dati per confermare la modifica**
		        await this.fetchReclassifiedLabels();
		
		        this.$emit("showToast", {
		            severityType: "success",
		            titleText: "Successo",
		            bodyText: "Ordine aggiornato correttamente.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		
		    } catch (error) {
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: "Non è stato possibile aggiornare l'ordine. Riprova più tardi.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    }
		},
	  	/*
	  	async onReorder(event) {
		    try {
		        // Clona l'array prima di modificare (necessario per Vue)
		        let updatedList = [...this.tempReclassifiedLabels];
		
		        // Sposta l'elemento nella nuova posizione
		        const movedItem = updatedList.splice(event.oldIndex, 1)[0];
		        updatedList.splice(event.newIndex, 0, movedItem);
		
		        // Riassegna l'array per forzare Vue a riconoscere la modifica
		        this.tempReclassifiedLabels = [...updatedList];
		
		        // Ricalcola l'ordine per ogni elemento
		        this.tempReclassifiedLabels.forEach((item, index) => {
		            item.Order = index + 1;
		        });
		
		        // Sincronizza l'array principale con il nuovo ordine
		        this.reclassifiedLabels = this.reclassifiedLabels.map(label => {
		            const updatedItem = this.tempReclassifiedLabels.find(item => item.id === label.id);
		            return updatedItem ? { ...updatedItem } : label;
		        });
		
		        // Prepara il payload con l'ordine aggiornato
		        const reorderedData = this.tempReclassifiedLabels.map(item => ({
		            id: item.id,
		            newOrder: item.Order, // Nuovo ordine aggiornato
		        }));
		
		        // Invia il nuovo ordine al backend
		        await axios.post("/api/management-control/chart-of-account-reclassified/labels/reorder", { reorderedData });
		
		        // Ricarica i dati dal backend per confermare l'aggiornamento
		        await this.fetchReclassifiedLabels();
		
		        this.$emit("showToast", {
		            severityType: "success",
		            titleText: "Successo",
		            bodyText: "Ordine aggiornato correttamente.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    } catch (error) {
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: "Non è stato possibile aggiornare l'ordine. Riprova più tardi.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    }
		},*/
    	
    	
    	async onReorderEnd(event) {
        	try {
            	const reorderedData = this.reclassifiedLabels.map((item, index) => ({
                	id: item.id,
                	newOrder: index + 1,
            	}));

            	await axios.post(
                	"/api/management-control/chart-of-account-reclassified/labels/reorder",
                	{ reorderedData }
            	);

            	//console.log("Riordinamento completato:", reorderedData);
        	} catch (error) {
            	//console.error("Errore durante il riordino:", error);
        	}
    	},
	  	
	  	// Apri la modale per creare una nuova sezione
	    openCreateSectionModal() {
			this.showCreateSectionModal = true;
	        this.newSection = {
	            name: "",
	            description: "",
	            ledger: this.selectedTab, // Imposta il ledger al codice corretto
	        };
	    },
	    
	    // acquisisce la lista dei ledgers per le sezioni
	    async loadLedgers() {
            try {
		        const response = await axios.get("/api/management-control/ledgers");
		        if (response.data.status) {
		            this.ledgers = response.data.data;
		        } else {
		            console.error("Errore nell'API:", response.data.message);
		        }
		    } catch (error) {
		        console.error("Errore durante il caricamento dei ledger:", error);
		    }
        },
	    
	  	// Chiudi la modale e resetta i dati
	    closeCreateSectionModal() {
	      	this.showCreateSectionModal = false;
	      	this.newSection = { name: '', description: '', ledger : '' }; // Resetta i dati
	      	this.editingSection = null; // Resetta la sezione in modifica
          	this.editMode = false;
	    },
	    
	    // Apri la modale per modificare una sezione
	    editSection(section) {
	      	this.editMode = true;
	      	this.editingSection = section; // Salva la sezione in modifica
	      	this.showCreateSectionModal = true;
	      	this.newSection = {
	        	name: section.Name,
	        	description: section.Description,
	      		ledger: section.Ledger || "", // Aggiungi il ledger
	      	}; // Prepopola i dati
	    },
	    
	    // apre la form di conferma per l'eliminazione di una sezione
	    async deleteSection(section) {
		    if (section.Accounts && section.Accounts.length > 0) {
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: "Per eliminare la sezione, devi prima disassociare tutti i conti.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		        return;
		    }
		
		    try {
		        const response = await axios.delete(
		            `/api/management-control/chart-of-account-reclassified/labels/${section.id}`
		        );
		
		        if (response.data.status) {
		            // Rimuovi la sezione localmente
		            this.reclassifiedLabels = this.reclassifiedLabels.filter(
		                (label) => label.id !== section.id
		            );
		
		            this.$emit("showToast", {
		                severityType: "success",
		                titleText: "Eliminato",
		                bodyText: "Sezione eliminata con successo.",
		                position: "tr",
		                lenghtLife: 3000,
		            });
		        } else {
		            throw new Error(response.data.message || "Errore sconosciuto");
		        }
		    } catch (error) {
		        //console.error("Errore durante l'eliminazione:", error);
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: "Non è stato possibile eliminare la sezione. Riprova più tardi.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    }
		},
	    
	    // Salva la nuova sezione o aggiorna quella esistente
	    async saveSection() {
			
		    // Verifica unicità del nome sezione
		    /*
		    const existingSection = this.reclassifiedLabels.find(
		      (label) =>
		        label.Name.toLowerCase() === this.newSection.name.toLowerCase() &&
		        (!this.editMode || label.id !== this.editingSection.id)
		    );*/
		    const existingSection = this.reclassifiedLabels.find(
			  (label) =>
			    label.Name.toLowerCase() === this.newSection.name.toLowerCase() &&
			    label.Ledger === this.newSection.ledger &&
			    (!this.editMode || label.id !== this.editingSection.id) // Ignora l'ID in modifica
			);
		
		    if (existingSection) {
		    	this.$emit('showToast', {
		        	severityType: 'error',
		        	titleText: 'Errore',
		        	bodyText: 'Esiste già una sezione con questo nome e lo stesso Ledger.',
		        	position: 'tr',
		        	lenghtLife: 3000,
		      	});
		      	return;
		    }
		
		    try {
		      	if (this.editMode) {
		        	// Aggiorna la sezione esistente
		        	await axios.put(
		          		`/api/management-control/chart-of-account-reclassified/labels/${this.editingSection.id}`,
		          		{
		            		name: this.newSection.name,
		            		description: this.newSection.description,
		          		}
		        	);
		
		        	// Aggiorna i dati localmente
		        	this.reclassifiedLabels = this.reclassifiedLabels.map((label) =>
		          		label.id === this.editingSection.id
		            	? {
		                	...label,
    						//Accounts: label.Accounts || [], // Inizializza come array vuoto se manca
		                	Name: this.newSection.name,
		                	Description: this.newSection.description,
		              	}
		            	: label
		        	);
		
		        	this.$emit('showToast', {
		          		severityType: 'success',
		          		titleText: 'Successo',
		          		bodyText: 'Sezione aggiornata con successo.',
		          		position: 'tr',
		          		lenghtLife: 3000,
		        	});
		      	} else {
					  
					if (!this.newSection.ledger) {
				        this.$emit('showToast', {
				            severityType: 'error',
				            titleText: 'Errore',
				            bodyText: 'Seleziona un ledger valido.',
				            position: 'tr',
				            lenghtLife: 3000,
				        });
				        return;
				    }
					
					  
		        	// Salva una nuova sezione
		        	const maxOrder = Math.max(...this.reclassifiedLabels.map((label) => label.Order), 0);
		        	//const maxOrder = this.reclassifiedLabels.length
				    //    ? Math.max(...this.reclassifiedLabels.map((label) => label.Order), 0)
				    //    : 0;
		        	const newOrder = maxOrder + 1;
		
		        	const response = await axios.post(
		          		'/api/management-control/chart-of-account-reclassified/labels',
		          		{
		            		name: this.newSection.name,
		            		description: this.newSection.description,
		            		ledger: this.newSection.ledger,
		            		order: newOrder,
		          		}
		        	);
		
					// Ricarica tutte le sezioni
		            await this.fetchReclassifiedLabels();
		
		/*
					// Recupera la descrizione del ledger associata
		            const ledgerDescription = this.ledgers.find(
		                (ledger) => ledger.Ledger === this.newSection.ledger
		            )?.LedgerDescription || "Descrizione non disponibile";
		
		        	// Aggiungi la nuova sezione localmente
		        	this.reclassifiedLabels.push({
		          		id: response.data.id,
		          		Name: this.newSection.name,
		          		Description: this.newSection.description,
		          		LedgerDescription: ledgerDescription,
		          		Order: newOrder,
		          		Accounts: [], // Inizializza il campo Accounts come array vuoto
		        	});
		*/
		        	this.$emit('showToast', {
		          		severityType: 'success',
		          		titleText: 'Successo',
		          		bodyText: 'Sezione creata con successo.',
		          		position: 'tr',
		          		lenghtLife: 3000,
		        	});
		      	}
		
		      	// Chiudi e resetta la modale
		      	this.closeCreateSectionModal();
		    } catch (error) {
		      	//console.error('Errore durante il salvataggio della sezione:', error);
		      	/*
		      	this.$emit('showToast', {
		        	severityType: 'error',
		        	titleText: 'Errore',
		        	bodyText: 'Impossibile completare l\'operazione. Riprova più tardi.',
		        	position: 'tr',
		        	lenghtLife: 3000,
		      	});*/
		      	let errorMessage = 'Impossibile completare l\'operazione. Riprova più tardi.';
				  
				  if (error.response && error.response.data && error.response.data.message) {
				    errorMessage = error.response.data.message;
				  }
				
				  this.$emit('showToast', {
				    severityType: 'error',
				    titleText: 'Errore',
				    bodyText: errorMessage,
				    position: 'tr',
				    lenghtLife: 3000,
				  });
		      	
		    }
		    
		    // Forza il rendering del draggable
    		this.draggableKey = Date.now();
		},
		
		// Apri modale creazione conto
	    openCreateAccountModal(label) {
	        this.newAccount = { 
				Account: '', 
				Description: '', 
				Ledger: label.Ledger, 
				LabelId: label.id 
			};
	        this.showCreateAccountModal = true;
	    },
	
	    // Chiudi modale creazione conto
	    closeCreateAccountModal() {
	        this.showCreateAccountModal = false;
	        this.isEditMode = false; // Resetta il flag
	        this.newAccount = { Account: '', Description: '', Ledger: '', LabelId: null };
	    },
	
	    // Salva nuovo conto riclassificato
	    /*
	    async saveAccount() {
	        try {
	            const response = await axios.post(
	                '/api/management-control/chart-of-account-reclassified/create',
	                this.newAccount
	            );
	
	            if (response.data.status) {
	                this.$emit('showToast', {
	                    severityType: 'success',
	                    titleText: 'Successo',
	                    bodyText: 'Conto riclassificato creato con successo.',
	                    position: 'tr',
	                    lenghtLife: 3000,
	                });
	
	                // Aggiorna le etichette
	                this.fetchReclassifiedLabels();
	                this.closeCreateAccountModal();
	            } else {
	                // Mostra errore specifico dal server
		            this.$emit('showToast', {
		                severityType: 'error',
		                titleText: 'Errore',
		                bodyText: response.data.message || 'Errore sconosciuto durante la creazione del conto.',
		                position: 'tr',
		                lenghtLife: 3000,
		            });
	            }
	        } catch (error) {
	            // Errore generico
		        this.$emit('showToast', {
		            severityType: 'error',
		            titleText: 'Errore',
		            bodyText: 'Il numero di conto esiste già o si è verificato un errore. Riprova.',
		            position: 'tr',
		            lenghtLife: 3000,
		        });
		        //console.error('Errore durante la creazione del conto:', error);
	        }
	    },
	    */	
	    
	    async saveAccount() {
		    try {
		        const endpoint = this.isEditMode
		            ? `/api/management-control/chart-of-account-reclassified/update/${this.newAccount.id}`
		            : `/api/management-control/chart-of-account-reclassified/create`;
		
		        const payload = {
		            Account: this.newAccount.Account,
		            Description: this.newAccount.Description,
		            Ledger: this.newAccount.Ledger,
		            LabelId: this.newAccount.LabelId,
		        };
		
		        const response = this.isEditMode
		            ? await axios.put(endpoint, payload) // Utilizza PUT per l'edit
		            : await axios.post(endpoint, payload); // Utilizza POST per il create
		
		        if (response.data.status) {
		            this.$emit('showToast', {
		                severityType: 'success',
		                titleText: this.isEditMode ? 'Conto aggiornato' : 'Conto creato',
		                bodyText: 'Operazione completata con successo.',
		                position: 'tr',
		                lenghtLife: 3000,
		            });
		
		            // Aggiorna i dati delle etichette e chiudi la modale
		            this.fetchReclassifiedLabels();
		            this.closeCreateAccountModal();
		        } else {
		            throw new Error(response.data.message || 'Errore sconosciuto.');
		        }
		    } catch (error) {
		        this.$emit('showToast', {
		            severityType: 'error',
		            titleText: 'Errore',
		            bodyText: error.response?.data?.message || 'Errore durante il salvataggio.',
		            position: 'tr',
		            lenghtLife: 3000,
		        });
		    }
		},




	    
	    // Conferma eliminazione conto riclassificato
		confirmDeleteAccount(account) {
			if (confirm(`Sei sicuro di voler eliminare il conto "${account.Account}"?\nEventuali conti originali associati verranno disassociati.`)) {
				this.deleteReclassifiedAccount(account);
			}
		},
		
		// apre la form di modifica per il conto riclassificato
		openEditAccountModal(account, labelId) {
			console.log("Dati ricevuti per la modifica:", account); // Debug
		    this.newAccount = { 
		        id: account.id,
		        Account: account.Account,
		        Description: account.Description,
		        Ledger: account.Ledger,
		        LabelId: labelId,
		    };
		    this.isEditMode = true; // Assicurati che sia settato correttamente
		    this.showCreateAccountModal = true;
		},
	    
	    // Elimina conto riclassificato
		async deleteReclassifiedAccount(account) {
		    try {
		        const response = await axios.delete(`/api/management-control/chart-of-account-reclassified/delete/${account.Account}`);
		        if (response.data.status) {
		            this.$emit("showToast", {
		                severityType: "success",
		                titleText: "Eliminato",
		                bodyText: "Conto riclassificato eliminato con successo.",
		                position: "tr",
		                lenghtLife: 3000,
		            });
		
		            // Aggiorna le etichette con i conti riclassificati
		            await this.fetchReclassifiedLabels();
		
		            // Aggiorna la lista dei conti originali
		            await this.fetchChartOfAccounts();
		        } else {
		            throw new Error(response.data.message || "Errore sconosciuto");
		        }
		    } catch (error) {
		        console.error("Errore durante l'eliminazione del conto riclassificato:", error);
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: "Non è stato possibile eliminare il conto riclassificato. Riprova più tardi.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    }
		},
    
    	// se la riga è diattivata assegno classe specifica
    	rowClass(data) {
			return data.Disabled === 1 ? 'disabled-row' : '';
    	},
    	
    	// acquisisce elenco completo dei ledgers per la select/option
    	async fetchLedgerReclassifiedOptions() {
		    try {
		        const response = await axios.get('/api/management-control/ledgers');
		        //console.log(response);
		        if (response.data.status) {
		            this.ledgerReclassifiedOptions = response.data.data.map((ledger) => ({
		                label: `${ledger.LedgerDescription}`,
		                value: ledger.Ledger,
		            }));
		            //console.log(this.ledgerReclassifiedOptions);
		        } else {
		            //console.error('Errore API: Dati non disponibili');
		        }
		    } catch (error) {
		        //console.error('Errore durante il recupero dei Ledger:', error);
		    }
		},
		
		// apre la modale di visualizzazione dei conti associati al riclassificato
		openViewAssociatedAccountsModal(account) {
		    this.selectedReclassifiedAccount = account || {}; // Assegna un oggetto vuoto se account è undefined
		
		    // Recupera i conti associati
		    this.fetchAssociatedAccounts(account.id)
		        .then(() => {
		            // Mostra la modale solo dopo il recupero dei dati
		            this.showAssociatedAccountsModal = true;
		        })
		        .catch((error) => {
		            console.error("Errore durante il recupero dei conti associati:", error);
		            this.$emit("showToast", {
		                severityType: "error",
		                titleText: "Errore",
		                bodyText: "Impossibile recuperare i conti associati. Riprova più tardi.",
		                position: "tr",
		                lenghtLife: 3000,
		            });
		        });
		},

		
		// Funzione per recuperare i conti associati al conto riclassificato
		async fetchAssociatedAccounts(reclassifiedAccountId) {
		    try {
		        const response = await axios.get(`/api/management-control/chart-of-account-reclassified/associated/${reclassifiedAccountId}`);
		        if (response.data.status) {
		            this.associatedAccounts = response.data.data;
		        } else {
		            this.associatedAccounts = [];
		            throw new Error(response.data.message || "Errore sconosciuto durante il recupero dei conti associati.");
		        }
		    } catch (error) {
		        this.$emit("showToast", {
		            severityType: "error",
		            titleText: "Errore",
		            bodyText: error.message || "Errore durante il recupero dei conti associati.",
		            position: "tr",
		            lenghtLife: 3000,
		        });
		    }
		},
		
		// funzione per acquisire il numero di conti originali associati ad un conto riclassificato
		async fetchAssociatedAccountsCounts() {
	        try {
	            const response = await axios.get('/api/management-control/chart-of-account-reclassified/associated-accounts-count');
	            if (response.data.status) {
	                this.associatedAccountsCounts = response.data.data; // Salva i dati nel frontend
	            } else {
	                console.error('Errore nel recupero dei conti associati:', response.data.message);
	            }
	        } catch (error) {
	            console.error('Errore durante il recupero dei conti associati:', error);
	        }
	    },
		
		
	},
	
  	mounted() {
    	this.checkTableExists();
    	this.fetchReclassifiedLabels();
    	this.fetchLedgerReclassifiedOptions(); // Carica i Ledger
    	this.loadLedgers();
    	this.fetchAssociatedAccountsCounts();
    	
    	// Inizializza i conti visibili dopo il caricamento dei dati
		  this.$nextTick(() => {
		    this.initializeVisibleAccounts();
		  });
  	},
  	
  	watch: {
    // Quando cambia la selezione manuale, aggiorna lo stato del checkbox globale
	  selectedAccounts() {
	    this.selectAllVisible =
	      this.visibleAccounts.every(account =>
	        this.selectedAccounts.includes(account)
	      ) && this.visibleAccounts.length > 0;
	  },
	  
	  selectedReclassifiedAccountForAssociation(newValue, oldValue) {
        console.log("🛑 Cambio selezione conto riclassificato:", oldValue, "→", newValue);

        if (newValue === null && oldValue) {
            console.log("🛑 Reset bloccato, ripristino:", oldValue);
            this.selectedReclassifiedAccountForAssociation = oldValue;
        } else {
            console.log("✅ Nuovo conto riclassificato selezionato:", newValue);
        }
    },
	
	  // Quando cambiano i dati visibili, aggiorna lo stato del checkbox globale
	  visibleAccounts() {
	    this.selectAllVisible =
	      this.visibleAccounts.every(account =>
	        this.selectedAccounts.includes(account)
	      ) && this.visibleAccounts.length > 0;
	  },
	  
	  selectedTab() {
        this.tempReclassifiedLabels = this.reclassifiedLabels.filter(label => label.Ledger === this.selectedTab);
	    },
	    reclassifiedLabels: {
	        handler() {
	            this.tempReclassifiedLabels = this.reclassifiedLabels.filter(label => label.Ledger === this.selectedTab);
	        },
	        deep: true
	    },
	  
	  filteredData: {
	    handler() {
	      this.$nextTick(() => {
	        this.initializeVisibleAccounts();
	      });
	    },
	    immediate: true, // Esegui il watcher anche al caricamento iniziale
	  },
	  
  },
  	
};
</script>

<style scoped>
	.page-container {
		background-color: #2c2c2c; /* Sfondo scuro per l'intera pagina */
	  	color: #ffffff; /* Testo bianco */
	  	padding: 20px;
	}
	
	.content-wrapper {
	  	display: flex;
	  	gap: 20px; /* Spaziatura tra le due aree */
	}
	
	.left-area, .right-area {
	  	flex: 1; /* Entrambe le aree occupano lo stesso spazio */
	  	padding: 15px;
	  	border-radius: 8px;
	  	padding-bottom: 150px; /* Spaziatura extra per evitare sovrapposizioni */
	}
	
	.left-area {
	  	background-color: #3a3a3a; /* Sfondo scuro per la sezione sinistra */
	}
	
	.right-area {
	  	background-color: #3a3a3a; /* Sfondo scuro per la sezione destra */
	}
	
	.alert {
	  	font-size: 1rem;
	  	font-weight: bold;
	  	padding: 15px;
	  	border-radius: 5px;
	  	margin-top: 10px;
	}
	
	.alert-danger {
	  	background-color: rgba(220, 53, 69, 0.1);
	  	border: 1px solid rgba(220, 53, 69, 0.5);
	  	color: #dc3545;
	}
	
	.alert-info {
	  	background-color: rgba(23, 162, 184, 0.1);
	  	border: 1px solid rgba(23, 162, 184, 0.5);
	  	color: #17a2b8;
	}
	
	.disabled-row {
	  	background-color: rgba(255, 165, 0, 0.2);
	}
	/*
	.draggable-item {
	  	display: flex;
	  	align-items: center;
	  	background-color: #2c2c2c;
	  	margin: 5px 0;
	  	padding: 10px;
	  	border-radius: 4px;
	  	cursor: grab;
	}
	
	.draggable-item:hover {
	  	background-color: #383838;
	}
	*/
	.d-flex {
    	display: flex;
    	flex-direction: column;
    	gap: 1rem;
	}

	.drag-handle {
    	cursor: grab;
	}
	
	.label-name {
	  	font-weight: bold;
	  	margin-right: 10px;
	}
	
	.label-description {
	  	font-size: 0.9rem;
	  	color: #aaa;
	}
	
	.dialog-wide .p-dialog {
	  	width: 60% !important; /* Modifica la larghezza della modale */
	  	max-width: 800px;
	}

	
	
	.group-header {
	    padding: 1rem 0;
	    border-bottom: 1px solid #ddd;
	}
	
	.group-header h5 {
	    margin: 0;
	}
	
	.group-header p {
	    margin: 0;
	    color: #666;
	}
	
	.accounts-table {
	    width: 100%;
	    border-collapse: collapse;
	    margin-top: 1rem;
	}
	
	.accounts-table td {
	    padding: 0.5rem;
	    border-bottom: 1px solid #ddd;
	}
	
	.card-container {
	    display: flex;
	    flex-direction: column;
	    gap: 1rem;
	}
	
	.card-header {
	  display: flex;
	  align-items: center;
	  padding: 0.75rem 1rem;
	  border-bottom: 1px solid #ddd;
	  /*background-color: #f8f9fa;*/
	}
	
	.card-body {
	    padding: 1rem;
	}
	
	.drag-handle {
	  cursor: grab;
	  display: flex;
	  align-items: center;
	  justify-content: center;
	  width: 2rem;
	  height: 2rem;
	  font-size: 1.25rem;
	}
	
	.drag-placeholder {
	    background-color: rgba(255, 255, 0, 0.3); /* Evidenzia la posizione */
	    border: 2px dashed #ff0;
	}
	
	.dragging-item {
	    opacity: 0.6;
	    transform: scale(1.05);
	    transition: transform 0.2s ease-in-out;
	}
	
	.section-info {
	  flex-grow: 1;
	  padding-left: 0.5rem;
	}
	
	.section-info h5 {
	  margin: 0;
	  font-size: 1rem;
	}
	
	.section-info p {
	  margin: 0;
	  font-size: 0.875rem;
	  color: #6c757d;
	}
	
	.action-buttons {
	  display: flex;
	  align-items: center;
	}
	
	
	:deep(.button-row) {
	    display: flex;
	    justify-content: flex-end; /* Allinea i pulsanti a destra */
	    gap: 10px; /* Spaziatura tra i pulsanti */
	}
	
	:deep(.button-row button) {
	    width: auto; /* Imposta la larghezza automatica */
	    min-width: 100px; /* Aggiungi una larghezza minima per uniformità */
	}

	div.vuedraggable--drag {
    	background-color: rgba(255, 255, 0, 0.2) !important; /* Evidenzia l'elemento durante il drag */
    	border: 2px solid #ff0 !important;
	}

	.associated-accounts-modal {
	    overflow-y: auto; /* Scroll verticale */
	    height: calc(100% - 60px); /* Altezza dinamica sottraendo lo spazio della testata */
	}
	
	.associated-accounts-modal table {
	    width: 100%;
	    border-collapse: collapse;
	}
	
	.associated-accounts-dialog {
	    display: flex;
	    flex-direction: column;
	    width: 80%; /* Larghezza fissa */
	    max-width: 800px; /* Limite massimo */
	    height: 80vh; /* Altezza fissa */
	    max-height: 80vh; /* Altezza massima */
	    background-color: #3a3a3a; /* Colore di sfondo scuro */
	    border-radius: 8px; /* Angoli arrotondati per un aspetto elegante */
	    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Ombra per evidenziare la finestra */
	    overflow: hidden; /* Rimuove eventuali overflow */
	}
	
	.associated-accounts-dialog .p-dialog-titlebar {
	    position: sticky;
	    top: 0;
	    z-index: 10;
	    background-color: #2c2c2c; /* Mantieni il colore scuro */
	    flex-shrink: 0;
	}
	
	.associated-accounts-dialog .p-dialog-content {
	    flex-grow: 1;
	    overflow-y: auto; /* Scroll solo verticale */
	    background-color: #3a3a3a; /* Mantieni il colore uniforme anche nel contenuto */
	    padding: 1rem;
	}
	
	.associated-accounts-table-container {
	    height: 100%;
	    overflow-y: auto; /* Scroll verticale per la tabella */
	    padding: 1rem;
	    background-color: #3a3a3a; /* Uniforma il colore al resto della modale */
	}

	.no-accounts-message {
        color: #ffffff;
        text-align: center;
        margin-top: 20px;
        font-size: 1.2rem;
    }
.ledger-and-actions {
    display: flex;
    justify-content: flex-end; /* Allinea il contenuto a destra */
    gap: 1rem; /* Spaziatura tra il ledger e i bottoni */
}

.ledger-and-actions .text-muted {
    font-size: 0.875rem; /* Leggermente più piccolo rispetto al testo normale */
}

	/* Allineamento per il checkbox globale */
	input[type="checkbox"] {
	  margin-right: 5px;
	}






.header-row {
  display: flex; /* Layout flessibile per disporre gli elementi orizzontalmente */
  justify-content: space-between; /* Distribuisci gli elementi alle estremità */
  align-items: center; /* Allinea verticalmente al centro */
  padding: 0 10px; /* Margine interno */
}

.header-checkbox {
  display: flex;
  align-items: center; /* Allinea verticalmente la checkbox e il testo */
  gap: 8px; /* Spazio tra la checkbox e il label */
}

.header-actions {
  display: flex;
  align-items: center; /* Allinea il contatore e il bottone orizzontalmente */
  gap: 15px; /* Spaziatura tra contatore e bottone */
}

.selected-counter {
  font-size: 1rem;
  color: #ffffff; /* Colore testo bianco */
  font-weight: bold;
}

.btn-send-account {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border: none;
  border-radius: 50%;
  font-size: 18px;
  transition: background-color 0.3s, color 0.3s;
}

.btn-send-account:not(.disabled) {
  background-color: #28a745; /* Verde per bottone attivo */
  color: #fff;
  cursor: pointer;
}

.btn-send-account:not(.disabled):hover {
  background-color: #218838; /* Verde più scuro per hover */
}

.btn-send-account.disabled {
  background-color: #ccc; /* Grigio per bottone disattivato */
  color: #666;
  cursor: not-allowed;
}


.ledger-validation-modal .p-dialog {
    width: 80% !important;
    max-width: 900px;
    height: 80vh !important;
    max-height: 80vh;
}

.ledger-validation-modal .alert {
    font-size: 1.2rem;
    padding: 15px;
    text-align: center;
}

.ledger-validation-modal ul {
    list-style-type: none;
    padding: 0;
}

.ledger-validation-modal ul li {
    padding: 5px;
    font-size: 1.1rem;
    border-bottom: 1px solid #ddd;
}

.ledger-validation-modal .btn-secondary {
    padding: 10px 20px;
    font-size: 1rem;
}

.clickable-text {
    color: rgba(255, 255, 255, 0.6);
    cursor: pointer;
    text-decoration: underline;
}
.clickable-text:hover {
    color: rgba(255, 255, 255, 1);
}


.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.atk-ai-btn {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px 15px;
  font-size: 16px;
  cursor: pointer;
  border-radius: 5px;
  transition: background 0.3s;
}

.atk-ai-btn:hover {
  background: #0056b3;
}


.tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.tabs button {
    padding: 10px 20px;
    border: none;
    background-color: #444;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s;
}

.tabs button.active-tab {
    background-color: #007bff;
}

.tabs button:hover {
    background-color: #0056b3;
}



</style>
