"use client";
import React from "react";

import Image from "next/image";
import Link from "next/link";

import FormWrapper from "@/Components/FormWrapper";
import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import Button from "@/Components/Button";

import { loginAuth } from "@/services/common";
import { swal } from "@/utils/helpers";
import { applicationForLeave } from "@/utils/routes";

function LoginFeature() {
  const onSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const formData = new FormData(e.currentTarget);

    const res = await loginAuth(formData);
    if (!res.status) {
      swal(res.message, res.status);
      return;
    }

    localStorage.setItem("users_data", JSON.stringify(res.users_data));
    window.location.href = "/application-for-leave";
  };

  return (
    <div className="flex flex-col items-center justify-center mt-5 gap-3">
      <Image
        src="/images/el-salvador-logo.png"
        alt="El Salvador Logo"
        width={200}
        height={200}
      />

      <div className="w-full max-w-[600px] rounded shadow bg-white text-black p-5">
        <h3 className="text-center font-bold uppercase text-xl">log in</h3>

        <div className="mt-5">
          <FormWrapper
            customClassName="p-5"
            autoComplete="off"
            onSubmit={onSubmit}
          >
            <InputWrapper>
              <InputLabel>email</InputLabel>
              <TextInput
                type="email"
                name="email"
                placeholder="Enter your email here"
              />
            </InputWrapper>

            <InputWrapper>
              <InputLabel>password</InputLabel>
              <TextInput
                type="password"
                name="password"
                placeholder="Enter your password here"
              />
            </InputWrapper>

            <InputWrapper customClass="!block text-end">
              <Link
                href="/forgot-password"
                className="text-blue-500 hover:underline font-bold text-xs"
              >
                Forgot password?
              </Link>
            </InputWrapper>

            <InputWrapper customClass="mt-3">
              <Button type="submit">Log in</Button>
            </InputWrapper>
          </FormWrapper>
        </div>
      </div>
    </div>
  );
}

export default LoginFeature;
