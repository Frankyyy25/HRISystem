"use client";
import { useState, useEffect } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";

import FormWrapper from "@/Components/FormWrapper";
import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import SelectInput from "@/Components/SelectInput";
import Button from "@/Components/Button";
import SpinnerOverlay from "@/Components/SpinnerOverlay";

import { accountTypes } from "@/static/dropdownOptions";
import { UserDetails } from "@/utils/types";
import {
  swal,
  customFormData,
  reloadPage,
  swal_confirm,
} from "@/utils/helpers";

import { getUserDetails, updateUserDetails } from "@/services/users";

function SettingsFeature() {
  const [loading, setLoading] = useState(false);
  const [data, setData] = useState<UserDetails["data"] | null>(null);

  const [password, setPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");
  const [accountType, setAccountType] = useState("");

  useEffect(() => {
    fetchUserDetails();
  }, []);

  const fetchUserDetails = async () => {
    setLoading(true);
    const result = await getUserDetails({});

    if (!result.status) {
      swal(result.message, false);
      return;
    }

    setData(result.data);
    setAccountType((result?.data?.account_type as unknown as string) || "");
    setLoading(false);
  };

  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const formData = customFormData(e.currentTarget, true);

    const conf = await swal_confirm("Do you want to save the changes?");
    if (!conf) return;

    setLoading(true);
    const result = await updateUserDetails(formData);

    swal(result.message, result.status);
    setLoading(false);

    if (result.status) {
      reloadPage(2500, true, "/login");
    }
  };

  return (
    <FeatureWrapper>
      <FormWrapper onSubmit={handleSubmit} autoComplete="off">
        <InputWrapper>
          <InputLabel>email address</InputLabel>
          <TextInput
            type="email"
            name="email"
            placeholder="Enter email address here"
            defaultValue={data?.email || ""}
          />
        </InputWrapper>

        <InputWrapper>
          <InputLabel>account level/position</InputLabel>
          <SelectInput
            name="user_account_type"
            value={accountType}
            options={accountTypes}
            onChange={setAccountType}
            placeholder="Select account level/position"
          />
        </InputWrapper>

        <InputWrapper>
          <InputLabel>password</InputLabel>
          <TextInput
            type="password"
            name="password"
            placeholder="Enter password here"
            value={password}
            onChange={(value) => setPassword(value)}
          />
        </InputWrapper>

        <InputWrapper>
          <InputLabel>confirm password</InputLabel>
          <TextInput
            type="password"
            name="confirm_password"
            placeholder="Enter confirm password here"
            value={confirmPassword}
            onChange={(value) => setConfirmPassword(value)}
          />
        </InputWrapper>

        <div className="flex flex-row items-center justify-center gap-3">
          <Button type="submit" className="!w-[150px]">
            Save
          </Button>
          <Button className="!w-[150px] bg-red-500 hover:bg-red-600">
            Cancel
          </Button>
        </div>
      </FormWrapper>

      {loading && <SpinnerOverlay />}
    </FeatureWrapper>
  );
}

export default SettingsFeature;
