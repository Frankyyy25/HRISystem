"use client";
import React, { useState, useEffect } from "react";

import { ListPlus, ListX } from "lucide-react";

import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import Button from "@/Components/Button";

import { FormFamilyBackgroundProps } from "../types";
import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

function FormFamilyBackground() {
  const { empData } = useAddEmployeeContext();
  const data: FormFamilyBackgroundProps["data"] = empData?.family_background;

  const [childrensInput, setChildrensInput] = useState(1);

  useEffect(() => {
    if (!data) return;

    setChildrensInput(data.children.length);
  }, [data]);

  return (
    <div className="pb-3">
      <h3 className="font-bold capitalize">family background</h3>
      <div className="mt-2">
        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>spouse&apos;s surname</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_surname]"
              placeholder="Enter spouse's surname here"
              defaultValue={data?.spouse_surname || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>name extension</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_name_extension]"
              placeholder="JR., SR., III, etc."
              defaultValue={data?.spouse_name_extension || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>first name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_first_name]"
              placeholder="Enter first name here"
              defaultValue={data?.spouse_first_name || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>middle name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_middle_name]"
              placeholder="Enter middle name here"
              defaultValue={data?.spouse_middle_name || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>occupation</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_occupation]"
              placeholder="Enter occupation here"
              defaultValue={data?.spouse_occupation || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>employer/business name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_employer_business_name]"
              placeholder="Enter employer/business name here"
              defaultValue={data?.spouse_employer_business_name || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>business address</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_business_address]"
              placeholder="Enter business address here"
              defaultValue={data?.spouse_business_address || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>telephone no.</InputLabel>
            <TextInput
              type="text"
              name="family_bg[spouse_telephone_no]"
              placeholder="Enter telephone no. here"
              defaultValue={data?.spouse_telephone_no || ""}
            />
          </InputWrapper>
        </div>

        {/* childrens */}
        {Array.from({ length: childrensInput }).map((_, index) => (
          <div key={index} className="flex flex-row justify-between gap-3 pb-3">
            <InputWrapper customClass="w-[80%]">
              <InputLabel customClass="flex flex-row items-center gap-3">
                name of children
                <Button
                  className="!w-[30px] !flex items-center justify-center"
                  onClick={() => setChildrensInput((prev) => prev + 1)}
                >
                  <ListPlus size={16} />
                </Button>
                {index > 0 && (
                  <Button
                    className="!w-[30px] !flex items-center justify-center bg-red-500 hover:bg-red-600"
                    onClick={() => setChildrensInput((prev) => prev - 1)}
                  >
                    <ListX size={16} />
                  </Button>
                )}
              </InputLabel>
              <TextInput
                type="text"
                name="family_bg[children_name][]"
                placeholder="Enter name of child here"
                defaultValue={data?.children?.[index]?.child_name || ""}
              />
            </InputWrapper>

            <InputWrapper customClass="w-[20%]">
              <InputLabel>date of birth</InputLabel>
              <TextInput
                type="date"
                name="family_bg[children_date_of_birth][]"
                placeholder="Enter child's date of birth here"
                defaultValue={data?.children?.[index]?.child_birthdate || ""}
              />
            </InputWrapper>

            {data?.children && (
              <TextInput
                type="hidden"
                name="family_bg[children_id][]"
                defaultValue={data?.children?.[index]?.id || ""}
              />
            )}
          </div>
        ))}

        {/* fathers */}
        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>fathers&apos;s surname</InputLabel>
            <TextInput
              type="text"
              name="family_bg[fathers_surname]"
              placeholder="Enter father's surname here"
              defaultValue={data?.fathers_surname || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>name extension</InputLabel>
            <TextInput
              type="text"
              name="family_bg[fathers_name_extension]"
              placeholder="JR., SR., III, etc."
              defaultValue={data?.fathers_name_extension || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>first name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[fathers_first_name]"
              placeholder="Enter first name here"
              defaultValue={data?.fathers_first_name || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>middle name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[fathers_middle_name]"
              placeholder="Enter middle name here"
              defaultValue={data?.fathers_middle_name || ""}
            />
          </InputWrapper>
        </div>

        {/* mothers */}
        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>mothers&apos;s surname</InputLabel>
            <TextInput
              type="text"
              name="family_bg[mothers_surname]"
              placeholder="Enter mother's surname here"
              defaultValue={data?.mothers_surname || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>name extension</InputLabel>
            <TextInput
              type="text"
              name="family_bg[mothers_name_extension]"
              placeholder="JR., SR., III, etc."
              defaultValue={data?.mothers_name_extension || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>first name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[mothers_first_name]"
              placeholder="Enter first name here"
              defaultValue={data?.mothers_first_name || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>middle name</InputLabel>
            <TextInput
              type="text"
              name="family_bg[mothers_middle_name]"
              placeholder="Enter middle name here"
              defaultValue={data?.mothers_middle_name || ""}
            />
          </InputWrapper>
        </div>
      </div>
    </div>
  );
}

export default FormFamilyBackground;
