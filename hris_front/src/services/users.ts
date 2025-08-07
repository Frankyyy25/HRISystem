import { post } from "@/utils/axios";
const prefix = "users/" as const;

import { UserDetails, CommonResponseProps } from "@/utils/types";
import { getCommonPayload } from "@/utils/helpers";

export const getUserDetails = async (data: object): Promise<UserDetails> => {
  const url = prefix + "get-user-details";
  const payload = {
    ...getCommonPayload(),
    ...data,
  };

  const response = await post(url, payload);
  return response;
};

export const updateUserDetails = async (
  data: object
): Promise<CommonResponseProps> => {
  const url = prefix + "update-user-details";

  const response = await post(url, data);
  return response;
};
