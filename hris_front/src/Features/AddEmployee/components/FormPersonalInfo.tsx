"use client";
import React, { useReducer, useState } from "react";

import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import CheckboxInput from "@/Components/CheckboxInput";
import SelectInput from "@/Components/SelectInput";

import ImageModal from "@/Components/ImageModal";
import OtherFilesModal from "./OtherFilesModal";

import { jobPositions, jobDepartments } from "@/static/dropdownOptions";

import {
  sexCheckboxReducer,
  initialSexCheckboxState,
} from "../reducers/SexCheckbox";
import {
  civilStatusCheckboxReducer,
  initialCivilStatusCheckboxState,
} from "../reducers/CivilStatusCheckbox";
import {
  citizenshipCheckboxReducer,
  initialCitizenshipCheckboxState,
} from "../reducers/CitizenshipCheckbox";

import { FormPersonalInfoProps } from "../types";
import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

function FormPersonalInfo() {
  const { empData } = useAddEmployeeContext();
  const data: FormPersonalInfoProps["data"] = empData?.employee_details;
  const otherFiles: FormPersonalInfoProps["otherFiles"] =
    empData?.other_files || [];

  const [sexState, sexDispatch] = useReducer(
    sexCheckboxReducer,
    initialSexCheckboxState
  );
  const [civilStatusState, civilStatusDispatch] = useReducer(
    civilStatusCheckboxReducer,
    initialCivilStatusCheckboxState
  );
  const [citizenshipState, citizenshipDispatch] = useReducer(
    citizenshipCheckboxReducer,
    initialCitizenshipCheckboxState
  );

  const [position, setPosition] = useState("");
  const [department, setDepartment] = useState("");
  const [showSignature, setShowSignature] = useState(false);
  const [showOtherFiles, setShowOtherFiles] = useState(false);

  return (
    <div className="pb-3">
      <h3 className="font-bold capitalize">personal information</h3>
      <div className="mt-2">
        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>surname</InputLabel>
            <TextInput
              type="text"
              name="personal_info[surname]"
              placeholder="Enter surname here"
              defaultValue={data?.surname || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>name extension</InputLabel>
            <TextInput
              type="text"
              name="personal_info[name_extension]"
              placeholder="JR., SR., III, etc."
              defaultValue={data?.name_extension || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>first name</InputLabel>
            <TextInput
              type="text"
              name="personal_info[first_name]"
              placeholder="Enter first name here"
              defaultValue={data?.first_name || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>middle name</InputLabel>
            <TextInput
              type="text"
              name="personal_info[middle_name]"
              placeholder="Enter middle name here"
              defaultValue={data?.middle_name || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>date of birth</InputLabel>
            <TextInput
              type="date"
              name="personal_info[date_of_birth]"
              placeholder="Enter date of birth here"
              defaultValue={data?.date_of_birth || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>place of birth</InputLabel>
            <TextInput
              type="text"
              name="personal_info[place_of_birth]"
              placeholder="Enter place of birth here"
              defaultValue={data?.place_of_birth || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>sex</InputLabel>
            <div className="flex flex-row gap-3">
              <CheckboxInput
                name="personal_info[sex]"
                label="male"
                value="1"
                checked={data?.sex === 1 || sexState.male}
                onChange={() =>
                  sexDispatch({ type: "male", payload: !sexState.male })
                }
              />
              <CheckboxInput
                name="personal_info[sex]"
                label="female"
                value="2"
                checked={data?.sex === 2 || sexState.female}
                onChange={() =>
                  sexDispatch({ type: "female", payload: !sexState.female })
                }
              />
            </div>
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>civil status</InputLabel>
            <div className="flex flex-row gap-3">
              <CheckboxInput
                name="personal_info[civil_status]"
                label="single"
                value="1"
                checked={data?.civil_status === 1 || civilStatusState.single}
                onChange={() =>
                  civilStatusDispatch({
                    type: "single",
                    payload: !civilStatusState.single,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[civil_status]"
                label="married"
                value="2"
                checked={data?.civil_status === 2 || civilStatusState.married}
                onChange={() =>
                  civilStatusDispatch({
                    type: "married",
                    payload: !civilStatusState.married,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[civil_status]"
                label="widowed"
                value="3"
                checked={data?.civil_status === 3 || civilStatusState.widowed}
                onChange={() =>
                  civilStatusDispatch({
                    type: "widowed",
                    payload: !civilStatusState.widowed,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[civil_status]"
                label="separated"
                value="4"
                checked={data?.civil_status === 4 || civilStatusState.separated}
                onChange={() =>
                  civilStatusDispatch({
                    type: "separated",
                    payload: !civilStatusState.separated,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[civil_status]"
                label="other&#47;s"
                value="5"
                checked={data?.civil_status === 5 || civilStatusState.others}
                onChange={() =>
                  civilStatusDispatch({
                    type: "others",
                    payload: !civilStatusState.others,
                  })
                }
              />
            </div>
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>height</InputLabel>
            <TextInput
              type="number"
              name="personal_info[height]"
              placeholder="Enter height (m) here"
              defaultValue={data?.height || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>weight</InputLabel>
            <TextInput
              type="number"
              name="personal_info[weight]"
              placeholder="Enter weight (kg) here"
              defaultValue={data?.weight || ""}
            />
          </InputWrapper>
        </div>

        <div className="pb-3">
          <InputWrapper>
            <InputLabel>blood type</InputLabel>
            <TextInput
              type="text"
              name="personal_info[blood_type]"
              placeholder="Enter blood type here"
              defaultValue={data?.blood_type || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>GSIS ID no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[gsis_id_no]"
              placeholder="Enter gsis id no. here"
              defaultValue={data?.gsis_id_no || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>PAG-IBIG ID no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[pag_ibig_id_no]"
              placeholder="Enter pag-ibig id no. here"
              defaultValue={data?.pag_ibig_id_no || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>PHILHEALTH no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[philhealth_no]"
              placeholder="Enter philhealth no. here"
              defaultValue={data?.philhealth_no || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>SSS no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[sss_no]"
              placeholder="Enter sss no. here"
              defaultValue={data?.sss_no || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>TIN no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[tin_no]"
              placeholder="Enter tin no. here"
              defaultValue={data?.tin_no || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>agency employee no.</InputLabel>
            <TextInput
              type="text"
              name="personal_info[agency_employee_no]"
              placeholder="Enter agency employee no. here"
              defaultValue={data?.agency_employee_no || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>citizenship</InputLabel>
            <div className="flex flex-row gap-3">
              <CheckboxInput
                name="personal_info[citizenship]"
                label="filipino"
                value="1"
                checked={data?.citizenship === 1 || citizenshipState.filipino}
                onChange={() =>
                  citizenshipDispatch({
                    type: "filipino",
                    payload: !citizenshipState.filipino,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[citizenship]"
                label="dual citizenship"
                value="2"
                checked={data?.citizenship === 2 || citizenshipState.dual}
                onChange={() =>
                  citizenshipDispatch({
                    type: "dual",
                    payload: !citizenshipState.dual,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[citizenship]"
                label="by birth"
                value="3"
                checked={data?.citizenship === 3 || citizenshipState.byBirth}
                onChange={() =>
                  citizenshipDispatch({
                    type: "byBirth",
                    payload: !citizenshipState.byBirth,
                  })
                }
              />
              <CheckboxInput
                name="personal_info[citizenship]"
                label="by naturalization"
                value="4"
                checked={
                  data?.citizenship === 4 || citizenshipState.byNaturalization
                }
                onChange={() =>
                  citizenshipDispatch({
                    type: "byNaturalization",
                    payload: !citizenshipState.byNaturalization,
                  })
                }
              />
            </div>
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>indicate citizenship country</InputLabel>
            <TextInput
              type="text"
              name="personal_info[citizenship_country]"
              placeholder="Enter citizenship country if dual citizenship here"
              defaultValue={data?.citizenship_country || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[80%]">
            <InputLabel>residential address</InputLabel>
            <TextInput
              type="text"
              name="personal_info[residential_address]"
              placeholder="House/Block/Lot No., Street, Subdivision/Village, Barangay, City/Municipality Province"
              defaultValue={data?.residential_address || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[20%]">
            <InputLabel>zip code</InputLabel>
            <TextInput
              type="text"
              name="personal_info[residential_address_zip_code]"
              placeholder="Enter zip code here"
              defaultValue={data?.residential_address_zip_code || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[80%]">
            <InputLabel>permanent address</InputLabel>
            <TextInput
              type="text"
              name="personal_info[permanent_address]"
              placeholder="House/Block/Lot No., Street, Subdivision/Village, Barangay, City/Municipality Province"
              defaultValue={data?.permanent_address || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[20%]">
            <InputLabel>zip code</InputLabel>
            <TextInput
              type="text"
              name="personal_info[permanent_address_zip_code]"
              placeholder="Enter zip code here"
              defaultValue={data?.permanent_address_zip_code || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[30%]">
            <InputLabel>telephone no.</InputLabel>
            <TextInput
              type="tel"
              name="personal_info[telephone_no]"
              placeholder="Enter telephone no. here"
              defaultValue={data?.telephone_no || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[30%]">
            <InputLabel>mobile no.</InputLabel>
            <TextInput
              type="tel"
              name="personal_info[mobile_no]"
              placeholder="Enter mobile no. here"
              defaultValue={data?.mobile_no || ""}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[30%]">
            <InputLabel>e-mail address</InputLabel>
            <TextInput
              type="email"
              name="personal_info[email_address]"
              placeholder="Enter e-email address here (if any)"
              defaultValue={data?.email_address || ""}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>
              attach E-Signature{" "}
              {data?.e_signature_image && (
                <span
                  className="text-blue-500 underline text-xs lowercase cursor-pointer"
                  onClick={() => setShowSignature(!showSignature)}
                >
                  view file
                </span>
              )}
            </InputLabel>
            <TextInput type="file" name="personal_info[e_signature]" />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>
              attach other files{" "}
              {otherFiles && otherFiles.length > 0 && (
                <span
                  className="text-blue-500 underline text-xs lowercase cursor-pointer"
                  onClick={() => setShowOtherFiles(!showOtherFiles)}
                >
                  view file
                </span>
              )}
            </InputLabel>
            <TextInput
              type="file"
              name="personal_info[other_files][]"
              multiple={true}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row justify-between gap-3 pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>position</InputLabel>
            <SelectInput
              name="personal_info[position]"
              value={data?.position || position}
              options={jobPositions}
              onChange={setPosition}
              placeholder="Select job position"
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>department</InputLabel>
            <SelectInput
              name="personal_info[department]"
              value={data?.department || department}
              options={jobDepartments}
              onChange={setDepartment}
              placeholder="Select job department"
            />
          </InputWrapper>
        </div>
      </div>

      {showSignature && (
        <ImageModal
          isOpen={showSignature}
          src={data?.e_signature_image as string}
          onClose={() => setShowSignature(false)}
        />
      )}

      {showOtherFiles && (
        <OtherFilesModal
          isOpen={showOtherFiles}
          onClose={() => setShowOtherFiles(false)}
          data={otherFiles}
        />
      )}
    </div>
  );
}

export default FormPersonalInfo;
