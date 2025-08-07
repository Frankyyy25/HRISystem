"use client";
import { useEffect } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";
import FormWrapper from "@/Components/FormWrapper";
import Button from "@/Components/Button";

import FormPersonalInfo from "./components/FormPersonalInfo";
import FormFamilyBackground from "./components/FormFamilyBackground";
import FormEducBackground from "./components/FormEducBackground";
import FormCivilServiceElig from "./components/FormCivilServiceElig";
import FormWorkExperience from "./components/FormWorkExperience";
import SpinnerOverlay from "@/Components/SpinnerOverlay";

import { useAddEmployee } from "./hooks/useAddEmployee";
import { AddEmployeeProps } from "./types";
import { useAddEmployeeContext } from "./contexts/AddEmployeeContext";

function AddEmployeeFeature({ employeeId }: AddEmployeeProps) {
  const { loading } = useAddEmployeeContext();
  const { onSaveForm, fetchEmployeeDetails, onUpdateDetails } =
    useAddEmployee();

  useEffect(() => {
    if (!employeeId) return;

    fetchEmployeeDetails({
      target_employee_id: employeeId || "",
    });
  }, [employeeId]);

  return (
    <FeatureWrapper>
      <FormWrapper
        customClassName="!block !gap-0"
        onSubmit={employeeId ? onUpdateDetails : onSaveForm}
      >
        <FormPersonalInfo />
        <FormFamilyBackground />
        <FormEducBackground />
        <FormCivilServiceElig />
        <FormWorkExperience />

        <div className="flex flex-row items-center justify-center gap-3">
          <Button type="submit" className="!w-[150px]">
            Submit
          </Button>
          <Button className="!w-[150px] bg-red-500 hover:bg-red-600">
            Cancel
          </Button>
        </div>

        {loading && <SpinnerOverlay />}
      </FormWrapper>
    </FeatureWrapper>
  );
}

export default AddEmployeeFeature;
