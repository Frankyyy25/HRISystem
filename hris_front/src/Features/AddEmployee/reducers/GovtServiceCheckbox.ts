import { GovtServiceCheckboxState, GovtServiceCheckboxAction } from "../types";

export const govtServiceCheckboxReducer = (
  state: GovtServiceCheckboxState,
  action: GovtServiceCheckboxAction
) => {
  switch (action.type) {
    case "yes":
      return {
        yes: action.payload,
        no: false,
      };
    case "no":
      return {
        yes: false,
        no: action.payload,
      };
    default:
      return state;
  }
};

export const initialGovtServiceCheckboxState: GovtServiceCheckboxState = {
  yes: false,
  no: false,
};
