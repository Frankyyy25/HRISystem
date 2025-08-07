"use client";
import React, { useState, useEffect } from "react";

import { ListPlus, ListX } from "lucide-react";

import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import Button from "@/Components/Button";
import CheckboxInput from "@/Components/CheckboxInput";

import { FormWorkExperienceProps } from "../types";
import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

function FormWorkExperience() {
  const { empData } = useAddEmployeeContext();
  const data: FormWorkExperienceProps["data"] = empData?.work_experience;

  const [servicesInputs, setServicesInputs] = useState(1);

  useEffect(() => {
    if (!data) return;

    setServicesInputs(data.length);
  }, [data]);

  const [govtService, setGovtService] = useState<string[]>(
    data?.map((d) => d.govt_service?.toString() || "0") || ["0"]
  );

  const handleGovtServiceChange = (index: number, value: string) => {
    const updated = [...govtService];
    updated[index] = value;
    setGovtService(updated);
  };

  return (
    <div className="pb-3">
      <div className="font-bold capitalize flex flex-row justify-between items-center">
        <div>
          work service experience <br />
          <span className="text-sm">
            (Include private employment. Start from the most recent) Description
            of duties should be indicated in the attached work experience sheet
          </span>
        </div>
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
              <InputWrapper customClass="w-[25%]">
                <InputLabel>inclusive dates from</InputLabel>
                <TextInput
                  type="date"
                  name="work_exp[inclusive_date_from][]"
                  placeholder="enter inclusive date from here"
                  defaultValue={data?.[index]?.inclusive_date_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>inclusive dates to</InputLabel>
                <TextInput
                  type="date"
                  name="work_exp[inclusive_date_to][]"
                  placeholder="enter inclusive date to here"
                  defaultValue={data?.[index]?.inclusive_date_to || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>position title</InputLabel>
                <TextInput
                  type="text"
                  name="work_exp[position_title][]"
                  placeholder="(write in full/do not abbreviate)"
                  defaultValue={data?.[index]?.position_title || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>department/agency/office/company</InputLabel>
                <TextInput
                  type="text"
                  name="work_exp[department][]"
                  placeholder="(write in full/do not abbreviate)"
                  defaultValue={data?.[index]?.department || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3 pb-3">
              <InputWrapper customClass="w-[25%]">
                <InputLabel>monthly salary</InputLabel>
                <TextInput
                  type="text"
                  name="work_exp[monthly_salary][]"
                  placeholder="enter monthly salary here"
                  defaultValue={data?.[index]?.monthly_salary || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>salary/job/pay/grade</InputLabel>
                <TextInput
                  type="text"
                  name="work_exp[salary][]"
                  placeholder="(if applicable, follow format: 00.0 increment)"
                  defaultValue={data?.[index]?.salary || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>status of appointment</InputLabel>
                <TextInput
                  type="text"
                  name="work_exp[status_of_appointment][]"
                  defaultValue={data?.[index]?.status_of_appointment || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[25%]">
                <InputLabel>gov&apos;t service</InputLabel>
                <div className="flex flex-row items-center gap-3">
                  <CheckboxInput
                    name="work_exp[govt_service][]"
                    label="No"
                    value="0"
                    checked={
                      data?.[index]?.govt_service === 0 ||
                      govtService[index] === "0"
                    }
                    onChange={() => handleGovtServiceChange(index, "0")}
                  />

                  <CheckboxInput
                    name="work_exp[govt_service][]"
                    label="Yes"
                    value="1"
                    checked={
                      data?.[index]?.govt_service === 1 ||
                      govtService[index] === "1"
                    }
                    onChange={() => handleGovtServiceChange(index, "1")}
                  />
                </div>
              </InputWrapper>

              {data && (
                <TextInput
                  type="hidden"
                  name="work_exp[id][]"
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

export default FormWorkExperience;
