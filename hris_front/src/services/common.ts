import { post } from "@/utils/axios";
const prefix = "common/" as const;

import { LoginAuthResponse } from "@/utils/types";

export const loginAuth = async (data: object): Promise<LoginAuthResponse> => {
  const url = prefix + "login";

  const response = await post(url, data);
  return response;
};
