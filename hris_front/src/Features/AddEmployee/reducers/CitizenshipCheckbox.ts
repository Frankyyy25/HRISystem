import { CitizenshipCheckboxState, CitizenshipCheckboxAction } from "../types";

export const citizenshipCheckboxReducer = (
  state: CitizenshipCheckboxState,
  action: CitizenshipCheckboxAction
) => {
  switch (action.type) {
    case "filipino":
      return {
        filipino: action.payload,
        dual: false,
        byBirth: false,
        byNaturalization: false,
      };
    case "dual":
      return {
        filipino: false,
        dual: action.payload,
        byBirth: false,
        byNaturalization: false,
      };
    case "byBirth":
      return {
        filipino: false,
        dual: false,
        byBirth: action.payload,
        byNaturalization: false,
      };
    case "byNaturalization":
      return {
        filipino: false,
        dual: false,
        byBirth: false,
        byNaturalization: action.payload,
      };
    default:
      return state;
  }
};

export const initialCitizenshipCheckboxState: CitizenshipCheckboxState = {
  filipino: false,
  dual: false,
  byBirth: false,
  byNaturalization: false,
};
