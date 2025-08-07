"use client";
import React, { useEffect, useState } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";
import TextInput from "@/Components/TextInput";
import EmployeeTable from "./components/EmployeeTable";

import { getEmployeeLists } from "@/services/employees";
import { GetEmployeeListsResponse } from "@/utils/types";
import { swal } from "@/utils/helpers";

function EmployeesFeature() {
  const [employees, setEmployees] = useState<GetEmployeeListsResponse["data"]>(
    []
  );
  const [search, setSearch] = useState<string | null>(null);

  useEffect(() => {
    fetchEmployeeLists();
  }, []);

  const fetchEmployeeLists = async (params = {}) => {
    const result = await getEmployeeLists(params);

    if (!result.status) {
      swal(result.message, false);
      return;
    }

    setEmployees(result.data);
  };

  const handleSearch = () => {
    fetchEmployeeLists({
      q: search,
    });
  };

  return (
    <FeatureWrapper>
      <div className="w-full mb-3 flex items-center justify-end">
        <TextInput
          placeholder="Search Employees"
          customClassName="!w-[250px]"
          type="text"
          name="search"
          value={search || ""}
          onChange={(value) => setSearch(value)}
          onEnter={handleSearch}
        />
      </div>
      <EmployeeTable data={employees} />
    </FeatureWrapper>
  );
}

export default EmployeesFeature;
