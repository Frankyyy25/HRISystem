import {
  EmployeeDetails,
  FamilyBackground,
  EducationBackground,
  CivilService,
  WorkExperience,
  OtherFiles,
  CommonModalProps,
  GetEmployeeDetailsResponse,
} from "@/utils/types";

export type SexCheckboxState = {
  male: boolean;
  female: boolean;
};
export type SexCheckboxAction =
  | { type: "male"; payload: boolean }
  | { type: "female"; payload: boolean };

export type CivilStatusCheckboxState = {
  single: boolean;
  married: boolean;
  widowed: boolean;
  separated: boolean;
  others: boolean;
};
export type CivilStatusCheckboxAction =
  | { type: "single"; payload: boolean }
  | { type: "married"; payload: boolean }
  | { type: "widowed"; payload: boolean }
  | { type: "separated"; payload: boolean }
  | { type: "others"; payload: boolean };

export type CitizenshipCheckboxState = {
  filipino: boolean;
  dual: boolean;
  byBirth: boolean;
  byNaturalization: boolean;
};
export type CitizenshipCheckboxAction =
  | { type: "filipino"; payload: boolean }
  | { type: "dual"; payload: boolean }
  | { type: "byBirth"; payload: boolean }
  | { type: "byNaturalization"; payload: boolean };

export type GovtServiceCheckboxState = {
  yes: boolean;
  no: boolean;
};
export type GovtServiceCheckboxAction =
  | { type: "yes"; payload: boolean }
  | { type: "no"; payload: boolean };

export type AddEmployeeProps = {
  employeeId?: string | number;
};

export interface FormPersonalInfoProps {
  data?: EmployeeDetails;
  otherFiles?: OtherFiles[];
}

export interface FormFamilyBackgroundProps {
  data?: FamilyBackground;
}

export interface FormEducBackgroundProps {
  data?: EducationBackground[];
}

export interface FormCivilServiceEligProps {
  data?: CivilService[];
}

export interface FormWorkExperienceProps {
  data?: WorkExperience[];
}

export interface OtherFilesModalProps extends CommonModalProps {
  data?: OtherFiles[];
}

export interface AddEmployeeContextType {
  empData: GetEmployeeDetailsResponse["data"] | null;
  setEmpData: React.Dispatch<
    React.SetStateAction<GetEmployeeDetailsResponse["data"] | null>
  >;
  loading: boolean;
  setLoading: React.Dispatch<React.SetStateAction<boolean>>;
}
