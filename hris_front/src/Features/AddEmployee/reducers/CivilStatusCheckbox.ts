import { CivilStatusCheckboxState, CivilStatusCheckboxAction } from "../types";

export const civilStatusCheckboxReducer = (
  state: CivilStatusCheckboxState,
  action: CivilStatusCheckboxAction
) => {
  switch (action.type) {
    case "single":
      return {
        single: action.payload,
        married: false,
        widowed: false,
        separated: false,
        others: false,
      };
    case "married":
      return {
        single: false,
        married: action.payload,
        widowed: false,
        separated: false,
        others: false,
      };
    case "widowed":
      return {
        single: false,
        married: false,
        widowed: action.payload,
        separated: false,
        others: false,
      };
    case "separated":
      return {
        single: false,
        married: false,
        widowed: false,
        separated: action.payload,
        others: false,
      };
    case "others":
      return {
        single: false,
        married: false,
        widowed: false,
        separated: false,
        others: action.payload,
      };
    default:
      return state;
  }
};

export const initialCivilStatusCheckboxState: CivilStatusCheckboxState = {
  single: false,
  married: false,
  widowed: false,
  separated: false,
  others: false,
};
