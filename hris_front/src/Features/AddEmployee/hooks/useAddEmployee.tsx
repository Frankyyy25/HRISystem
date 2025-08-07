"use client";
import React from "react";

import { swal, swal_confirm } from "@/utils/helpers";
import {
  addEmployee,
  getEmployeeDetails,
  updateEmployeeDetails,
  deleteOtherFiles,
} from "@/services/employees";

import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

export const useAddEmployee = () => {
  const { empData, setEmpData, setLoading } = useAddEmployeeContext();

  const onSaveForm = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const formData = new FormData(e.currentTarget);

    const conf = await swal_confirm("Are you sure you want to save changes?");
    if (!conf) return;

    setLoading(true);
    const result = await addEmployee(formData);
    swal(result.message, result.status);
    setLoading(false);

    if (result.status) {
      setTimeout(() => {
        location.reload();
      }, 3000);
    }
  };

  const fetchEmployeeDetails = async (params = {}) => {
    setLoading(true);
    const result = await getEmployeeDetails(params);

    if (!result.status) {
      swal(result.message, result.status);
      return;
    }

    setEmpData(result.data);
    setLoading(false);
  };

  const onUpdateDetails = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const formData = new FormData(e.currentTarget);
    const employeeId = empData?.employee_id as unknown as string;
    formData.append("target_employee_id", employeeId);

    const conf = await swal_confirm("Continue update changes?");
    if (!conf) return;

    setLoading(true);
    const result = await updateEmployeeDetails(formData);
    swal(result.message, result.status);
    setLoading(false);

    if (result.status) {
      setTimeout(() => {
        location.reload();
      }, 3000);
    }
  };

  const onDeleteOtherFiles = async (fileId: string | number) => {
    const conf = await swal_confirm(
      "Are you sure you want to delete this file?"
    );
    if (!conf) return;

    setLoading(true);
    const result = await deleteOtherFiles({ target_file_id: fileId });
    if (result) {
      swal(result.message, result.status);

      if (result.status) {
        const otherFiles = empData?.other_files?.filter(
          (file) => file.file_id !== fileId
        );

        setEmpData((prevData) => {
          if (!prevData) return prevData;

          return {
            ...prevData,
            other_files: otherFiles || [],
          };
        });

        setLoading(false);
      }
    }
  };

  return {
    onSaveForm,
    empData,
    setEmpData,
    fetchEmployeeDetails,
    onUpdateDetails,
    onDeleteOtherFiles,
  };
};
