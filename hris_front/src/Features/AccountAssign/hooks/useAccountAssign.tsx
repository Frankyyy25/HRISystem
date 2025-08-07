"use client";
import { useState } from "react";

import { getEmpBasicInfo, generateUserAccount } from "@/services/employees";
import { swal } from "@/utils/helpers";

export const useAccountAssign = () => {
  const [emailAddress, setEmailAddress] = useState<string>("");

  const fetchEmployeeInfo = async (target_employee_id: string) => {
    const result = await getEmpBasicInfo({
      target_employee_id,
    });

    if (!result.status) {
      swal(result.message, false);
      return;
    }

    setEmailAddress(result.data.email_address);
  };

  const handleGenerateUserAccount = async (
    employee_id: number,
    type: number
  ) => {
    const result = await generateUserAccount({
      employee_id,
      type,
    });

    swal(result.message, result.status);
  };

  return {
    emailAddress,
    setEmailAddress,
    fetchEmployeeInfo,
    handleGenerateUserAccount,
  };
};
