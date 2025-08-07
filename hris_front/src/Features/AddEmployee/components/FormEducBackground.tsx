import React from "react";

import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";

import { FormEducBackgroundProps } from "../types";
import { useAddEmployeeContext } from "../contexts/AddEmployeeContext";

function FormEducBackground() {
  const { empData } = useAddEmployeeContext();
  const data: FormEducBackgroundProps["data"] = empData?.education_background;

  return (
    <div className="pb-3">
      <h3 className="font-bold capitalize">educational background</h3>
      <div className="mt-2">
        <div className="pb-3">
          {/* elementary */}
          <InputWrapper customClass="pb-3">
            <InputLabel>elementary</InputLabel>
            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[name_of_school][]"
                placeholder="Name of school (write in full)"
                defaultValue={data?.[0].name_of_school || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[course][]"
                placeholder="Basic Education/Degree/Course (write in full)"
                defaultValue={data?.[0].course || ""}
              />
            </div>

            <div className="flex flex-row justify-between gap-3">
              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance from
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_from][]"
                  placeholder="Period of attendance from"
                  defaultValue={data?.[0].period_of_attendance_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance to
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_to][]"
                  placeholder="Period of attendance to"
                  defaultValue={data?.[0].period_of_attendance_to || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[highest_level_units_earned][]"
                placeholder="Highest level/units earned (if not graduated)"
                defaultValue={data?.[0].highest_level_units_earned || ""}
              />

              <TextInput
                type="number"
                name="educ_bg[year_graduated][]"
                placeholder="Year graduated"
                defaultValue={data?.[0].year_graduated || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[scholarship_award][]"
                placeholder="Scholarship/awards received"
                defaultValue={data?.[0].scholarship_award || ""}
              />

              <TextInput
                type="hidden"
                name="educ_bg[education_type][]"
                value="1"
              />

              {data?.[0] && (
                <TextInput
                  type="hidden"
                  name="educ_bg[id][]"
                  defaultValue={data?.[0].id || ""}
                />
              )}
            </div>
          </InputWrapper>

          {/* secondary */}
          <InputWrapper customClass="pb-3">
            <InputLabel>secondary</InputLabel>
            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[name_of_school][]"
                placeholder="Name of school (write in full)"
                defaultValue={data?.[1].name_of_school || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[course][]"
                placeholder="Basic Education/Degree/Course (write in full)"
                defaultValue={data?.[1].course || ""}
              />
            </div>

            <div className="flex flex-row justify-between gap-3">
              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance from
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_from][]"
                  placeholder="Period of attendance from"
                  defaultValue={data?.[1].period_of_attendance_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance to
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_to][]"
                  placeholder="Period of attendance to"
                  defaultValue={data?.[1].period_of_attendance_to || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[highest_level_units_earned][]"
                placeholder="Highest level/units earned (if not graduated)"
                defaultValue={data?.[1].highest_level_units_earned || ""}
              />

              <TextInput
                type="number"
                name="educ_bg[year_graduated][]"
                placeholder="Year graduated"
                defaultValue={data?.[1].year_graduated || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[scholarship_award][]"
                placeholder="Scholarship/awards received"
                defaultValue={data?.[1].scholarship_award || ""}
              />

              <TextInput
                type="hidden"
                name="educ_bg[education_type][]"
                value="2"
              />

              {data?.[1] && (
                <TextInput
                  type="hidden"
                  name="educ_bg[id][]"
                  defaultValue={data?.[1].id || ""}
                />
              )}
            </div>
          </InputWrapper>

          {/* vocational/trade course */}
          <InputWrapper customClass="pb-3">
            <InputLabel>vocational / trade course</InputLabel>
            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[name_of_school][]"
                placeholder="Name of school (write in full)"
                defaultValue={data?.[2].name_of_school || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[course][]"
                placeholder="Basic Education/Degree/Course (write in full)"
                defaultValue={data?.[2].course || ""}
              />
            </div>

            <div className="flex flex-row justify-between gap-3">
              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance from
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_from][]"
                  placeholder="Period of attendance from"
                  defaultValue={data?.[2].period_of_attendance_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance to
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_to][]"
                  placeholder="Period of attendance to"
                  defaultValue={data?.[2].period_of_attendance_to || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[highest_level_units_earned][]"
                placeholder="Highest level/units earned (if not graduated)"
                defaultValue={data?.[2].highest_level_units_earned || ""}
              />

              <TextInput
                type="number"
                name="educ_bg[year_graduated][]"
                placeholder="Year graduated"
                defaultValue={data?.[2].year_graduated || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[scholarship_award][]"
                placeholder="Scholarship/awards received"
                defaultValue={data?.[2].scholarship_award || ""}
              />

              <TextInput
                type="hidden"
                name="educ_bg[education_type][]"
                value="3"
              />

              {data?.[2] && (
                <TextInput
                  type="hidden"
                  name="educ_bg[id][]"
                  defaultValue={data?.[2].id || ""}
                />
              )}
            </div>
          </InputWrapper>

          {/* college */}
          <InputWrapper customClass="pb-3">
            <InputLabel>college</InputLabel>
            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[name_of_school][]"
                placeholder="Name of school (write in full)"
                defaultValue={data?.[3].name_of_school || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[course][]"
                placeholder="Basic Education/Degree/Course (write in full)"
                defaultValue={data?.[3].course || ""}
              />
            </div>

            <div className="flex flex-row justify-between gap-3">
              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance from
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_from][]"
                  placeholder="Period of attendance from"
                  defaultValue={data?.[3].period_of_attendance_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance to
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_to][]"
                  placeholder="Period of attendance to"
                  defaultValue={data?.[3].period_of_attendance_to || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[highest_level_units_earned][]"
                placeholder="Highest level/units earned (if not graduated)"
                defaultValue={data?.[3].highest_level_units_earned || ""}
              />

              <TextInput
                type="number"
                name="educ_bg[year_graduated][]"
                placeholder="Year graduated"
                defaultValue={data?.[3].year_graduated || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[scholarship_award][]"
                placeholder="Scholarship/awards received"
                defaultValue={data?.[3].scholarship_award || ""}
              />

              <TextInput
                type="hidden"
                name="educ_bg[education_type][]"
                value="4"
              />

              {data?.[3] && (
                <TextInput
                  type="hidden"
                  name="educ_bg[id][]"
                  defaultValue={data?.[3].id || ""}
                />
              )}
            </div>
          </InputWrapper>

          {/* graduate studies */}
          <InputWrapper customClass="pb-3">
            <InputLabel>graduate studies</InputLabel>
            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[name_of_school][]"
                placeholder="Name of school (write in full)"
                defaultValue={data?.[4].name_of_school || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[course][]"
                placeholder="Basic Education/Degree/Course (write in full)"
                defaultValue={data?.[4].course || ""}
              />
            </div>

            <div className="flex flex-row justify-between gap-3">
              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance from
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_from][]"
                  placeholder="Period of attendance from"
                  defaultValue={data?.[4].period_of_attendance_from || ""}
                />
              </InputWrapper>

              <InputWrapper customClass="w-[50%]">
                <InputLabel customClass="text-xs font-normal !text-[#98a1ae]">
                  Period of attendance to
                </InputLabel>
                <TextInput
                  type="date"
                  name="educ_bg[period_of_attendance_to][]"
                  placeholder="Period of attendance to"
                  defaultValue={data?.[4].period_of_attendance_to || ""}
                />
              </InputWrapper>
            </div>

            <div className="flex flex-row justify-between gap-3">
              <TextInput
                type="text"
                name="educ_bg[highest_level_units_earned][]"
                placeholder="Highest level/units earned (if not graduated)"
                defaultValue={data?.[4].highest_level_units_earned || ""}
              />

              <TextInput
                type="number"
                name="educ_bg[year_graduated][]"
                placeholder="Year graduated"
                defaultValue={data?.[4].year_graduated || ""}
              />

              <TextInput
                type="text"
                name="educ_bg[scholarship_award][]"
                placeholder="Scholarship/awards received"
                defaultValue={data?.[4].scholarship_award || ""}
              />

              <TextInput
                type="hidden"
                name="educ_bg[education_type][]"
                value="5"
              />

              {data?.[4] && (
                <TextInput
                  type="hidden"
                  name="educ_bg[id][]"
                  defaultValue={data?.[4].id || ""}
                />
              )}
            </div>
          </InputWrapper>
        </div>
      </div>
    </div>
  );
}

export default FormEducBackground;
