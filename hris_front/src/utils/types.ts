export interface CommonResponseProps {
  status: boolean;
  message?: string;
  has_next?: boolean;
  is_owner_flg?: boolean;
}

export type TextInputProps = {
  name?: string;
  id?: string;
  className?: string;
  customClassName?: string;
  autoComplete?: string;
  placeholder?: string;
  type?: string;
  value?: string | number;
  disabled?: boolean;
  multiple?: boolean;
  rows?: number;
  defaultValue?: string | number;
  accept?: string;
  onChange?: (value: string) => void;
  onBlur?: (e: React.FocusEvent<HTMLInputElement>) => void;
  onFocus?: (e: React.FocusEvent<HTMLInputElement>) => void;
  onKeyDown?: (e: React.KeyboardEvent<HTMLInputElement>) => void;
  onKeyUp?: (e: React.KeyboardEvent<HTMLInputElement>) => void;
  onKeyPress?: (e: React.KeyboardEvent<HTMLInputElement>) => void;
  onClick?: (e: React.MouseEvent<HTMLInputElement>) => void;
  onEnter?: () => void;
};

export interface ConfirmDialogProps {
  title?: string;
  message?: string;
  showCancelButton?: boolean;
  cancelButtonText?: string;
  showConfirmButton?: boolean;
  confirmButtonText?: string;
  onCancel?: () => void;
  onConfirm?: () => void;
  customClassName?: string;
}

export interface DataTableCommonProps<
  T extends Record<string, unknown> = Record<string, unknown>
> {
  children?: React.ReactNode;
  className?: string;
  tableWrapperClassName?: string;
  tableClassName?: string;
  customHeaderClassName?: string;
  customHeadTrClassName?: string;
  customThClassName?: string;
  customTBodyClassName?: string;
  customBodyTrClassName?: string;
  customTdClassName?: string;
  columns?: string[] | null[];
  data?: T[];
}
export interface ButtonCommonProps {
  children?: React.ReactNode;
  className?: string;
  type?: "button" | "submit" | "reset";
  disabled?: boolean;
  onClick?: () => void;
  title?: string;
}

export type TopNavbarProps = {
  pageTitle?: string;
  showBackButton?: boolean;
  pathToBack?: string | null;
};

export type FormWrapperProps = {
  children: React.ReactNode;
  customClassName?: string;
  autoComplete?: string;
  onSubmit?: (e: React.FormEvent<HTMLFormElement>) => void;
};

export interface CheckboxInputProps {
  name: string;
  customClassName?: string;
  checked?: boolean;
  value?: string;
  onChange?: (e: React.ChangeEvent<HTMLInputElement>) => void;
  label?: string;
  defaultChecked?: boolean;
}

export interface DatePickerProps {
  onDateSelect?: (date: Date | null) => void;
  onCancel?: () => void;
}

export interface CommonButtonProps {
  children?: React.ReactNode;
  customClassName?: string;
  onClick?: () => void;
  isActive?: boolean;
  isDisabled?: boolean;
}

export interface SelectOption {
  label: string;
  value: string | number;
}

export interface SelectInputProps {
  name: string;
  customClassName?: string;
  value?: string | number;
  onChange?: (value: string) => void;
  onClick?: () => void;
  options: SelectOption[];
  placeholder?: string;
  defaultValue?: string | number;
}

export type UsersData = {
  account_type: number;
  email: string;
  login_token: string;
};

export interface LoginAuthResponse extends CommonResponseProps {
  users_data?: UsersData;
}

export interface GetEmployeeListsResponse extends CommonResponseProps {
  data?: {
    id: number;
    mobile_no: string;
    position: string;
    department: string;
    full_name: string;
  }[];
}

export interface GetEmpBasicInfoResponse extends CommonResponseProps {
  data: {
    employee_id: number;
    first_name: string;
    middle_name: string;
    surname: string;
    name_extension: string;
    date_of_birth: string; // format: YYYY-MM-DD
    place_of_birth: string;
    sex: number;
    civil_status: number;
    height: string;
    weight: string;
    blood_type: string;
    gsis_id_no: string;
    pag_ibig_id_no: string;
    philhealth_no: string;
    sss_no: string;
    tin_no: string;
    agency_employee_no: string;
    citizenship_country: string;
    citizenship: number;
    residential_address: string;
    residential_address_zip_code: string;
    permanent_address: string;
    permanent_address_zip_code: string;
    telephone_no: string;
    mobile_no: string;
    email_address: string;
    e_signature_image: string | null;
    position: string | null;
    department: string | null;
    spouse_surname: string;
    spouse_name_extension: string;
    spouse_first_name: string;
    spouse_middle_name: string;
    spouse_occupation: string;
    spouse_employer_business_name: string;
    spouse_business_address: string;
    spouse_telephone_no: string;
    fathers_surname: string;
    fathers_name_extension: string;
    fathers_first_name: string;
    fathers_middle_name: string;
    mothers_surname: string;
    mothers_name_extension: string;
    mothers_first_name: string;
    mothers_middle_name: string;
  };
}

export interface LeaveRequest {
  leave_request_id: number;
  employee_id: number;
  commutation: number | string;
  commutation_txt: string;
  leave_type: number | string;
  leave_type_txt: string;
  leave_details_type: number | null | string;
  leave_details_type_txt: string;
  leave_details_specify: string;
  from_date: string;
  to_date: string;
  application_status: number | string;
  application_status_txt: string;
  with_pay_flg: number | string;
  with_pay_flg_txt: string;
  decline_type: number | null;
  decline_reason: string | null;
  file_attachment: string;
  date_filed: string;
  employee_fullname: string;
  total_days: number;
  from_date_txt: string;
  to_date_txt: string;
}

export interface GetEmployeesLeaveRequestsListsResponse
  extends CommonResponseProps {
  data?: LeaveRequest[];
}

export interface GetLeaveRequestsDetailsResponse extends CommonResponseProps {
  data?: LeaveRequest;
}

export interface UpdateLeaveRequestStatusPayload {
  leave_request_id: number;
  approve_type: number; // 1 for approve, 0 for decline
  decline_reason?: string;
}

export type LeaveApplicationStatusStyle = {
  [key: string]: { text: string; bg: string };
};

export interface EmployeeLeaveData {
  employee_id: number;
  leave_credits: number;
  full_name: string;
  total_vl_leaves: string;
  total_mfl_leaves: string;
  total_sl_leaves: string;
  total_ml_leaves: string;
  total_pl_leaves: string;
  total_spl_leaves: string;
  total_solo_leaves: string;
  total_study_leaves: string;
  total_vawc_leaves: string;
  total_rehab_leaves: string;
  total_slbw_leaves: string;
  total_emergency_leaves: string;
  total_adoption_leaves: string;
  total_other_leaves: string;
}

export interface GetLeavesSummartReportResponse extends CommonResponseProps {
  data?: EmployeeLeaveData[];
}

export interface GetEmployeeDetailsResponse extends CommonResponseProps {
  data?: {
    employee_id: number;
    employee_details: EmployeeDetails;
    family_background: FamilyBackground;
    education_background: EducationBackground[];
    civil_service: CivilService[];
    work_experience: WorkExperience[];
    other_files: OtherFiles[];
  };
}

export interface EmployeeDetails {
  first_name: string;
  middle_name: string;
  surname: string;
  name_extension: string;
  date_of_birth: string;
  place_of_birth: string;
  sex: number;
  civil_status: number;
  height: string;
  weight: string;
  blood_type: string;
  gsis_id_no: string;
  pag_ibig_id_no: string;
  philhealth_no: string;
  sss_no: string;
  tin_no: string;
  agency_employee_no: string;
  citizenship_country: string;
  citizenship: number;
  residential_address: string;
  residential_address_zip_code: string;
  permanent_address: string;
  permanent_address_zip_code: string;
  telephone_no: string;
  mobile_no: string;
  email_address: string;
  e_signature_image: string | null;
  position: string | null;
  department: string | null;
}

export interface FamilyBackground {
  spouse_surname: string;
  spouse_name_extension: string;
  spouse_first_name: string;
  spouse_middle_name: string;
  spouse_occupation: string;
  spouse_employer_business_name: string;
  spouse_business_address: string;
  spouse_telephone_no: string;
  fathers_surname: string;
  fathers_name_extension: string;
  fathers_first_name: string;
  fathers_middle_name: string;
  mothers_surname: string;
  mothers_name_extension: string;
  mothers_first_name: string;
  mothers_middle_name: string;
  children: Child[];
}

export interface Child {
  id?: number;
  child_name: string;
  child_birthdate: string;
}

export interface EducationBackground {
  id?: number;
  name_of_school: string;
  course: string;
  period_of_attendance_from: string;
  period_of_attendance_to: string;
  highest_level_units_earned: string;
  year_graduated: string;
  scholarship_award: string;
  education_type: number;
}

export interface CivilService {
  id?: number;
  career_service: string;
  rating: string;
  date_of_exam: string;
  place_of_exam: string;
  license_no: string;
  license_date_of_validity: string;
}

export interface WorkExperience {
  id?: number;
  inclusive_date_from: string;
  inclusive_date_to: string;
  position_title: string;
  department: string;
  monthly_salary: string;
  salary: string;
  status_of_appointment: string;
  govt_service: number;
}

export interface OtherFiles {
  file_id: number;
  file_name: string;
}

export interface CommonModalProps {
  isOpen?: boolean;
  onClose?: () => void;
}

export interface ImageModalProps extends CommonModalProps {
  src: string;
  alt?: string;
}

export interface UserDetails extends CommonResponseProps {
  data?: {
    id: number;
    employee_id: number;
    email: string;
    account_type: number;
    account_status: number;
    is_deleted: number;
    created_at: string;
    updated_at: string;
  };
}

export type GlobalContextType = {
  usersData?: UsersData | null;
  setUsersData: (data: UsersData | null) => void;
  getUsersData: () => UsersData | null;
};
