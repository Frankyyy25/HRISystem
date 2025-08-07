"use client";
import React, { useState, useEffect } from "react";

import { ListPlus, ListX } from "lucide-react";

import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import Button from "@/Components/Button";

import { FormCivilServiceEligProps } from "../types";
import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

function FormCivilServiceElig() {
  const { empData } = useAddEmployeeContext();
  const data: FormCivilServiceEligProps["data"] = empData?.civil_service;

  const [servicesInputs, setServicesInputs] = useState(1);

  useEffect(() => {
    if (!data) return;

    setServicesInputs(data.length);
  }, [data]);

  return (
    <div className="pb-3">
      <div className="font-bold capitalize flex flex-row justify-between items-center">
        civil service eligibility
        <div className="flex flex-row gap-2">
          <Button
            className="!w-[30px] !h-[30px] !flex items-center justify-center"
            title="Add more inputs"
            onClick={() => {
              setServicesInputs((prev) => prev + 1);
            }}
          >
            <ListPlus size={16} />
          </Button>
          <Button
            className="!w-[30px] !h-[30px] !flex items-center justify-center bg-red-500 hover:bg-red-600"
            title="remove one inputs"
            onClick={() => {
              if (servicesInputs > 1) {
                setServicesInputs((prev) => prev - 1);
              }
            }}
          >
            <ListX size={16} />
          </Button>
        </div>
      </div>
      <div className="mt-2">
        {Array.from({ length: servicesInputs }).map((_, index) => (
          <div key={index} className="mb-3 border-b-2 border-b-[#ccc]">
            <div className="flex flex-row justify-between gap-3 pb-3">
              <InputWrapper customClass="w-[30%]">
                <InputLabel>career service</InputLabel>
                <TextInput
                  type="text"
                  name="civil_service[career_service][]"
                  placeholder="RA 1080 (board/bar) under special LAWS/CES/CSEE
              barangay eligibility/driver's license"
                  defaultValue={data?.[index]?.career_service || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[30%]">
                <InputLabel>rating</InputLabel>
                <TextInput
                  type="text"
                  name="civil_service[rating][]"
                  placeholder="enter rating here (if applicable)"
                  defaultValue={data?.[index]?.rating || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[30%]">
                <InputLabel>date of examination/conferment</InputLabel>
                <TextInput
                  type="date"
                  name="civil_service[date_of_exam][]"
                  placeholder="enter examination/conferment date here (if applicable)"
                  defaultValue={data?.[index]?.date_of_exam || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3 pb-3">
              <InputWrapper customClass="w-[30%]">
                <InputLabel>place of examination/conferment</InputLabel>
                <TextInput
                  type="text"
                  name="civil_service[place_of_exam][]"
                  placeholder="enter place of examination/conferment here"
                  defaultValue={data?.[index]?.place_of_exam || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[30%]">
                <InputLabel>license no.</InputLabel>
                <TextInput
                  type="text"
                  name="civil_service[license_no][]"
                  placeholder="enter license no. here (if applicable)"
                  defaultValue={data?.[index]?.license_no || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[30%]">
                <InputLabel>license date of validity</InputLabel>
                <TextInput
                  type="date"
                  name="civil_service[license_date_of_validity][]"
                  placeholder="enter license date of validity date here (if applicable)"
                  defaultValue={data?.[index]?.license_date_of_validity || ""}
                />
              </InputWrapper>

              {data && (
                <TextInput
                  type="hidden"
                  name="civil_service[id][]"
                  defaultValue={data?.[index]?.id || ""}
                />
              )}
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default FormCivilServiceElig;
