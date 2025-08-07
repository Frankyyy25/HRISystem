"use client";
import React, { useState, useEffect } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";
import FormWrapper from "@/Components/FormWrapper";
import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import SelectInput from "@/Components/SelectInput";
import Button from "@/Components/Button";

import {
  leaveTypes,
  leaveDetailsTypeVacationOrSpecialPrivilege,
  leaveDetailsTypeSickLeave,
  leaveDetailsTypeStudyLeave,
  leaveDetailsTypeOthers,
  commutationType,
} from "@/static/dropdownOptions";

import { SelectOption } from "@/utils/types";
import { applyForLeave } from "@/services/employees";
import { customFormData, swal, swal_confirm } from "@/utils/helpers";

function ApplicationForLeaveFeature() {
  const [commutation, setCommutation] = useState("");
  const [leaveType, setLeaveType] = useState("");
  const [leaveDetailsType, setLeaveDetailsType] = useState("");
  const [detailsOfLeavePlaceholder, setDetailsOfLeavePlaceholder] =
    useState("");
  const [detailsOfLeaveOptions, setDetailsOfLeaveOptions] = useState<
    SelectOption[]
  >([]);
  const [specifyDetailsPlaceholder, setSpecifyDetailsPlaceholder] =
    useState("");

  useEffect(() => {
    handleLeaveTypeChange();
  }, [leaveType]);

  const handleLeaveTypeChange = () => {
    switch (leaveType) {
      case "1":
      case "6":
        setDetailsOfLeavePlaceholder(
          "In case of Vacation/Special Privilege Leave"
        );
        setDetailsOfLeaveOptions(leaveDetailsTypeVacationOrSpecialPrivilege);
        setSpecifyDetailsPlaceholder("Specify");
        break;
      case "3":
        setDetailsOfLeavePlaceholder("In case of Sick Leave");
        setDetailsOfLeaveOptions(leaveDetailsTypeSickLeave);
        setSpecifyDetailsPlaceholder("Specify Illness");
        break;
      case "8":
        setDetailsOfLeavePlaceholder("In case of Study Leave");
        setDetailsOfLeaveOptions(leaveDetailsTypeStudyLeave);
        setSpecifyDetailsPlaceholder("Not applicable");
        break;
      case "11":
        setDetailsOfLeavePlaceholder("Not applicable");
        setDetailsOfLeaveOptions([]);
        setSpecifyDetailsPlaceholder("Specify Illness");
        break;
      case "14":
        setDetailsOfLeavePlaceholder("Other purpose");
        setDetailsOfLeaveOptions(leaveDetailsTypeOthers);
        setSpecifyDetailsPlaceholder("Not applicable");
        break;

      default:
        setDetailsOfLeavePlaceholder("Not applicable");
        setDetailsOfLeaveOptions([]);
        setSpecifyDetailsPlaceholder("Not applicable");
        break;
    }
  };

  const onSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
  e.preventDefault();

  const form = e.currentTarget;
  const formData = customFormData(form, true);

  // ✅ Manually add required fields
  formData.append("employee_id", "1"); // Replace with actual logged-in employee ID
  formData.append("user_id", "1");     // Replace with actual logged-in user ID if required

  const conf = await swal_confirm("Do you want to apply for leave?");
  if (!conf) return;

  const res = await applyForLeave(formData);
  swal(res.message, res.status);

  if (res.status) {
    form.reset();
    setCommutation("");
    setLeaveType("");
    setLeaveDetailsType("");
    setDetailsOfLeaveOptions([]);
    setDetailsOfLeavePlaceholder("");
    setSpecifyDetailsPlaceholder("");
  }
};

  return (
    <FeatureWrapper>
      <FormWrapper onSubmit={onSubmit}>
        <div className="pb-3">
          <InputWrapper>
            <InputLabel>commutation</InputLabel>
            <SelectInput
              name="commutation"
              value={commutation}
              options={commutationType}
              onChange={setCommutation}
              placeholder="Select commutation type"
            />
          </InputWrapper>
        </div>
        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>type of leave to be availed of</InputLabel>
            <SelectInput
              name="leave_type"
              value={leaveType}
              onChange={setLeaveType}
              options={leaveTypes}
              placeholder="Select leave type"
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>details of leave</InputLabel>
            <SelectInput
              name="leave_details_type"
              value={leaveDetailsType}
              onChange={setLeaveDetailsType}
              options={detailsOfLeaveOptions}
              placeholder={detailsOfLeavePlaceholder}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>specify leave details</InputLabel>
            <TextInput
              type="text"
              name="leave_details_specify"
              placeholder={specifyDetailsPlaceholder}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>file attachment</InputLabel>
            <TextInput
              type="file"
              name="file_attachment"
              accept=".jpg, .jpeg, .png, .gif"
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>inclusive date from</InputLabel>
            <TextInput type="date" name="from_date" />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>inclusive date to</InputLabel>
            <TextInput type="date" name="to_date" />
          </InputWrapper>
        </div>

        <div className="flex flex-row items-center justify-center gap-3">
          <Button type="submit" className="!w-[150px]">
            Submit
          </Button>
          <Button className="!w-[150px] bg-red-500 hover:bg-red-600">
            Cancel
          </Button>
        </div>
      </FormWrapper>
    </FeatureWrapper>
  );
}

export default ApplicationForLeaveFeature;
