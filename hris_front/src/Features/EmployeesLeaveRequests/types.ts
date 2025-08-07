import { GetEmployeesLeaveRequestsListsResponse } from "@/utils/types";

export type ListTableProps = {
  data: GetEmployeesLeaveRequestsListsResponse["data"];
};

export type EmployeesLeaveRequestsProps = {
  listsType?: string;
};
