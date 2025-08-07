import { post } from "@/utils/axios";
const prefix = "employees/" as const;

import {
  CommonResponseProps,
  GetEmployeeListsResponse,
  GetEmpBasicInfoResponse,
  GetEmployeesLeaveRequestsListsResponse,
  GetLeaveRequestsDetailsResponse,
  UpdateLeaveRequestStatusPayload,
  GetLeavesSummartReportResponse,
  GetEmployeeDetailsResponse,
} from "@/utils/types";
import { getCommonPayload } from "@/utils/helpers";

export const addEmployee = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "add-employee";

  const response = await post(url, data);
  return response;
};

export const applyForLeave = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "apply-for-leave";

  const response = await post(url, data);
  return response;
};

export const getEmployeeLists = async (
  data?: object
): Promise<GetEmployeeListsResponse> => {
  const url = prefix + "get-employees-lists";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const getEmpBasicInfo = async (
  data?: object
): Promise<GetEmpBasicInfoResponse> => {
  const url = prefix + "get-basic-info";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const generateUserAccount = async (
  data?: object
): Promise<CommonResponseProps> => {
  const url = prefix + "generate-account";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const getLeaveRequestsLists = async (
  data?: object
): Promise<GetEmployeesLeaveRequestsListsResponse> => {
  const url = prefix + "get-leave-requests-lists";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const getLeaveRequestDetails = async (
  leave_request_id: number
): Promise<GetLeaveRequestsDetailsResponse> => {
  const url = prefix + "get-leave-requests-details";
  const payload = {
    ...getCommonPayload(),
    leave_request_id,
  };

  const response = await post(url, payload);
  return response;
};

export const updateLeaveRequestStatus = async (
  data: UpdateLeaveRequestStatusPayload
): Promise<CommonResponseProps> => {
  const url = prefix + "update-leave-request-status";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const getLeavesSummaryReport = async (
  data?: object
): Promise<GetLeavesSummartReportResponse> => {
  const url = prefix + "get-leaves-summary-report";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const getEmployeeDetails = async (
  data?: object
): Promise<GetEmployeeDetailsResponse> => {
  const url = prefix + "get-employee-details";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const updateEmployeeDetails = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "update-employee-details";

  const response = await post(url, data);
  return response;
};

export const deleteOtherFiles = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "delete-other-files";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const fetchMyLeavesRequests = async (
  data?: object
): Promise<GetEmployeesLeaveRequestsListsResponse> => {
  const url = prefix + "get-leave-requests-lists";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const cancelLeaveRequest = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "cancel-leave-request";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};
