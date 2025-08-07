import { SexCheckboxState, SexCheckboxAction } from "../types";

export const sexCheckboxReducer = (
  state: SexCheckboxState,
  action: SexCheckboxAction
) => {
  switch (action.type) {
    case "male":
      return { male: action.payload, female: !action.payload };
    case "female":
      return { male: !action.payload, female: action.payload };
    default:
      return state;
  }
};

export const initialSexCheckboxState: SexCheckboxState = {
  male: false,
  female: false,
};
