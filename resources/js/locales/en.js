export default {
  welcome: "Welcome",

  save: "Save",
  cancel: "Cancel",
  confirm: "Confirm",
  delete: "Delete",
  

  connector: {
    title: "Connector",
    orders: "Orders",
    transcodings: "Transcodings",
    settings: "Configuration"
  },

  languages: {
    messages: {
      updatedTitle: "Language updated",
      updated: "Language set to {lang}"
    }
  },
  
  theme: {
    changeToDark: "Switch to dark theme",
    changeToLight: "Switch to light theme"
  },

  users: {
    myprofile: "My Profile",
    name: "Name" ,
    lastname: "Lastname",
    telephone: "Telephone",
    telephone_mobile: "Mobile",
    changepsw: "Change Password",
    confirmpsw: "Confirm Password",
    continueconfirmpsw: "To continue, confirm your password.",
    insertpsw: "Insert your Password",
    newpsw: "New Password",
    repeatpsw: "Repeat Password",
    pswupd: "Password updated successfully",
    profileupd: "Profile updated successfully"
  },


  console:{
    userMnagement: "User management",
    disabledUsers: "Disabled users",
    blockedUsers:  "Blocked users",
    permissions:   "Permissions",
    roles:    "Roles",
    accesses: "Accesses",
    reactive: "Reactivate user",
    reacttiveMsg: "Successfully reactivated",
    tooltipDisable: "User disabled due to too many login attempts",
  },
  userManagement:{
    userManagement: "User management",
    addUser: "Add user",
  },

  datatable:{
    notFound: "No data found",
    keywordSearch: "Keyword Search",
    filterClear:"Clear",
    // Tooltip
    active: "Active User",
    block: "Account blocked due to failed login attempts",
    disabled: "Account disabled by the administrator",
    update: "Edit user data",
    permission: "Manage user status\n Enable, Disable or Unlock",
    delete: "Delete user",
    reset: "Reset user password",
    placeholderEmail: "Filter by email",
    placeholderName: "Filter by name",
    placeholderLastname: "Filter by lastname",
    placeholderRule: "Filter by role",
    placeholderStatus: "Filter by status",
    // checkbox
    active : "Active",
    disabled: "Disabled", 
    blocked: "Blocked (too many login attempts)",
  },

  datatableLocaleFilter: {
    startsWith: "Starts with",
    contains: "Contains",
    notContains: "Does not contain",
    endsWith: "Ends with",
    equals: "Equals",
    notEquals: "Not equal",
    noFilter: "No filter",
    filter: "Filter",
    clear: "Clear",
    apply: "Apply",
    matchAll: "Match all",
    matchAny: "Match any",
    addRule: "Add rule",
    removeRule: "Remove rule",
    accept: "Yes",
    reject: "No"
  },

  customer: {
    email:"Email",
    name:"Name",
    lastname:"Lastname",
    rule:"User Role",
    selectRule: "Select Rule",
    userStatus:" User Status",
    actions:"Actions",
    tel:"Telephone",
    cel:"Mobile"
  },
  modal: {
    newUser: "New User",
    block: {
      header: "Enable, Disable or Unlock User",
      msg: "Manage status of:",
      confirmDisable: "Do you want to disable the user?",
      confirmReenable: "User was manually disabled. Do you want to re-enable?",
      unlock: "User blocked after failed login attempts. Do you want to unlock?"
    },
    delete: {
      header: "Delete User",
      msg: "Are you sure you want to DELETE this user?",
      alert: "This action is permanent and cannot be undone."
    },
    reset: {
      header: "Are you sure you want to RESET the user's password?",
      msg: "The user will receive a temporary password directly via email.",
      alert: "This action is irreversible!"
    }
  },

toastr: {
  success: {
    titleCreate: "User Created",
    titleUpdateData: "Data Updated",
    titleUpdateStatus: "Status Updated",
    titleDelete: "User Deleted",
    titleResetPsw: "Password Reset",
    msgCreateUser: "User {name} {lastname} was successfully created.",
    msgUpdateStateUser: "User {name} {lastname}'s status was successfully updated.",
    msgUpdateDataUser: "User {name} {lastname}'s data was successfully updated.",
    msgDeleteUser: "User {name} {lastname} was successfully deleted.",
    msgResetPsw: "The password for user {name} {lastname} has been reset."
  },
  error: {
    titleCreate: "User Creation Error",
    titleUpdateData: "Data Update Error",
    titleUpdateStatus: "Status Update Error",
    titleDelete: "User Deletion Error",
    titleResetPsw: "Password Reset Error",
    msgCreateUser: "An error occurred while creating user {name}.",
    msgUpdateStateUser: "An error occurred while updating the status of user {name}.",
    msgUpdateDataUser: "An error occurred while updating the user's data.",
    msgDeleteUser: "An error occurred while deleting the user.",
    msgResetPsw: "An error occurred while resetting the password!"
  }
},

validationForm: {
  email: "Invalid email address",
  name: "First name is required",
  lastname: "Last name is required",
  rule: "Role is required"
},

// Sezione per form cambio password
changePsw: {
  title: "Change Password",
  newPsw : "New Password",
  confirmPsw: "Confirm Password",
  savePsw: "Update Password",
  pswSelect: "Choose a password",
  pswWeak: "Weak",
  pswStrong: "Moderate",
  pswVeryStrong: "Strong",
  pswMin: "At least 8 characters",
  pswMaiusc: "At least one UPPERCASE letter",
  pswMinus: "At least one lowercase letter",
  pswNumber: "At least one number",
  pswSpecial: "At least one special character",
  pswMatch: "Passwords must match",
  errors: {
    pswEmpty: "The password does not meet all the requirements.",
    pswMatch: "The passwords do not match.",
  }
},

sku: {
  // SkuOnfiguration
  main_title: 'SKU Configuration',
  tab: {
    father: 'SKU - Father',
    static: 'SKU - Static Variants',
    dynamic: 'SKU - Dynamic Variants',
    lists: 'SKU - Lists'

  },
  confirm_edit: {
    message: 'Are you sure you want to enable SKU configuration editing? This may compromise the system.',
    header: 'Confirm Edit',
    accept: 'Yes, edit',
    reject: 'Cancel'
  },
  validation: {
    title: 'Validation Error',
    errors: {
      missing_father: 'You must define at least one segment for the father SKU.',
      missing_static: 'You must define at least one segment for the static variants.',
      empty_name: 'All segments must have a name.',
      invalid_length: s => `The length of the segment "${s}" must be a positive integer.`,
      duplicates: label => `There are duplicate names in the "${label}" segments.`,
      too_long: 'The total SKU length (including separators) exceeds the 21 characters limit.'
    }
  },
  save: {
    success_summary: 'Save successful',
    success_detail: 'All SKU segments have been saved successfully',
    error_summary: 'Save error',
    error_detail: 'There was a problem saving the configuration.'
  },

  edit_warning_existing_structure: 'Warning: you are editing an existing SKU structure. Changing it may compromise already generated SKUs.',


  // SkuFather
  label_father: 'SKU Structure Configuration - Father',
  default_separator_title: 'Default Separator Configuration',
  default_separator_description: 'Select the separator to be used between the segments of the father SKU and the static variants. This character cannot be reused as a separator for dynamic variants.',
  add_segment: 'Add Segment',
  segment_configuration: 'SKU segment configuration',
  segment_name: 'Segment name',
  segment_has_list: "Has list",
  segment_length: 'Max characters',
  segment_skip_if_single: "Skip if single",
  segment_tooltip_drag: 'Drag to reorder segments',
  segment_tooltip_delete: 'Delete segment',
  segment_tooltip_position: 'Segment position',
  preview_father: 'Father SKU Preview',
  preview_full: 'Full SKU Preview',
  preview_father_length: 'Your father SKU is {length} characters long.',
  preview_father_warning: 'The father SKU exceeds the {max} available characters. No characters left for variants.',
  preview_father_remaining: 'You have {remaining} out of {max} characters left for the variants.',
  preview_full_warning: 'The full SKU length (father + variants) exceeds the {max} characters limit.',
  edit_structure: 'Edit Structure',
  save_structure: 'Save Structure',
  separator: {
    dash: 'Dash',
    slash: 'Slash',
    pipe: 'Pipe',
    dot: 'Dot',
    underscore: 'Underscore'
  },

  // SkuStaticVariant
  label_static: 'SKU Structure Configuration - Static Variants',
  static_separator_title: 'Separator',
  static_separator_description: 'The separator is the same as defined for the Father SKU and cannot be changed in this section.',
  preview_static: 'Static Variants SKU Preview',
  preview_static_length: 'The static SKU variants are {length} characters long.',
  preview_static_warning: 'The static SKU variants exceed the available {max} characters. No space left for father or dynamic variants.',
  preview_static_remaining: 'You have {remaining} out of {max} characters left for the father and dynamic variants.',

  // SkuDynamicVariant
  label_dynamic: 'SKU Structure Configuration - Dynamic Variants',
  dynamic_separator_title: 'Separator',
  dynamic_separator_description: 'The separator must be defined for each individual segment. It cannot be the same as the one used in the father SKU configuration.',
  preview_dynamic: 'Dynamic Variants SKU Preview',
  preview_dynamic_length: 'The dynamic SKU variants are {length} characters long.',
  preview_dynamic_warning: 'The dynamic SKU variants exceed the available {max} characters. No space left for father and static variants.',
  preview_dynamic_remaining: 'You have {remaining} out of {max} characters left for the father and static variants.',
  preview_dynamic_note: '*The count is indicative: dynamic variants may be combined in different ways (combinable or not) and not all may be selected for the SKU preview.',
  segment_preview_label: 'Segment preview:',
  toggle_preview_on: 'Show in preview',
  toggle_preview_off: 'Hidden in preview',
  toggle_preview_on_icon: 'pi pi-eye',
  toggle_preview_off_icon: 'pi pi-eye-slash',
  combinable_label: 'Combinable',

  // Generazione SKU
  generation: {
    father: 'Father',
    static_variant: 'Static Variants',
    dynamic_variant: 'Dynamic Variants',

    step1_title: 'Step 1: Segment Selection',
    step2_title: 'Step 2: SKU Preview',
    step3_title: 'Step 3: Confirmation and Save',

    uom: 'Unit of Measure',
    commodity_category: 'Commodity Category',
    homogeneous_category: 'Homogeneous Category',
    item_type: 'Item Type',
    select_prompt: 'Select',
    placeholder_input: 'Enter value (max {max} characters)',
    preview_button: 'View SKU Preview',

    // SKU Generation Confirmation
    confirmation: {
      title: 'Confirm SKU Generation',
      text: 'Are you sure you want to proceed with the SKU generation? The configured values will be saved permanently.',
      summary: {
        products: 'SKUs to generate',
        uom: 'U.M.',
        commodity_category: 'Commodity Category',
        homogeneous_category: 'Homogeneous Category',
        item_type: 'Item Type'
      },
      buttons: {
        save: 'Save SKUs',
        saving: 'Saving...',
        back: 'Back'
      }
    },

    description: 'Description',
      price: 'Price',
      back: 'Back',
      next: 'Next',
      preview: {
        empty: 'No SKUs to display. Please go back and generate at least one combination.'
      },

    validation: {
      title: "Validation Error",
      required: "Missing required field",
      maxlength: "Value too long",
      noFather: "At least one father segment must be selected",
      uomRequired: "Please select a unit of measure"
    }
  }


},

};
