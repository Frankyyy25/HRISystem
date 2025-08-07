"use client";
import { useState, useEffect } from "react";
import { useParams } from "next/navigation";

import FeatureWrapper from "@/Components/FeatureWrapper";
import { useAccountAssign } from "./hooks/useAccountAssign";

import FormWrapper from "@/Components/FormWrapper";
import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import SelectInput from "@/Components/SelectInput";
import Button from "@/Components/Button";

import { accountTypes } from "@/static/dropdownOptions";

function AccountAssignFeature() {
  const {
    emailAddress,
    setEmailAddress,
    fetchEmployeeInfo,
    handleGenerateUserAccount,
  } = useAccountAssign();

  const params = useParams();
  const employeeId = params.id as string;

  const [accountType, setAccountType] = useState("");

  useEffect(() => {
    fetchEmployeeInfo(employeeId);
  }, []);

  const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    handleGenerateUserAccount(parseInt(employeeId), parseInt(accountType));
  };

  return (
    <FeatureWrapper>
      <FormWrapper onSubmit={handleSubmit}>
        <InputWrapper>
          <InputLabel>email address</InputLabel>
          <TextInput
            type="text"
            name="email_address"
            placeholder="Enter email address here"
            disabled={true}
            value={emailAddress}
            onChange={(value) => setEmailAddress(value)}
          />
        </InputWrapper>

        <InputWrapper>
          <InputLabel>account level/position</InputLabel>
          <SelectInput
            name="account_type"
            value={accountType}
            options={accountTypes}
            onChange={setAccountType}
            placeholder="Select account level/position"
          />
        </InputWrapper>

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

export default AccountAssignFeature;
