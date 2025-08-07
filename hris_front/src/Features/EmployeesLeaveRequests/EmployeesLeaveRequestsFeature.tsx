"use client";
import React, { useEffect, useState } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";
import TextInput from "@/Components/TextInput";
import SelectInput from "@/Components/SelectInput";
import ListTable from "./components/ListTable";

import { GetEmployeesLeaveRequestsListsResponse } from "@/utils/types";
import { leaveRequestsListsFilter } from "@/static/dropdownOptions";
import {
  ACCOUNT_TYPES,
  LEAVE_APPLICATION_STATUS,
  EMP_LEAVE_REQ_LISTS_TYPES,
} from "@/utils/constants";
import {
  getLeaveRequestsLists,
  fetchMyLeavesRequests,
} from "@/services/employees";
import { swal } from "@/utils/helpers";
import { EmployeesLeaveRequestsProps } from "./types";

function EmployeesLeaveRequestsFeature({
  listsType = EMP_LEAVE_REQ_LISTS_TYPES.all,
}: EmployeesLeaveRequestsProps) {
  const [dataLists, setDataLists] = useState<
    GetEmployeesLeaveRequestsListsResponse["data"]
  >([]);
  const [search, setSearch] = useState<string | null>(null);
  const [applicationStatus, setApplicationStatus] = useState<string>("");

 useEffect(() => {
  let isMounted = true;

  const fetchData = async () => {
    const usersData = JSON.parse(localStorage.getItem("users_data") || "{}");

    if (listsType === EMP_LEAVE_REQ_LISTS_TYPES.my) {
      const result = await fetchMyLeavesRequests();

      if (isMounted) {
        if (result.status) {
          setDataLists(result.data);
        } else {
          swal(result.message, false);
        }
      }
    } else {
      const result = await getLeaveRequestsLists({
        application_status: "",
        employee_id: usersData.employee_id,
      });

      if (isMounted) {
        if (result.status) {
          setDataLists(result.data);
        } else {
          swal(result.message, false);
        }
      }
    }
  };

  fetchData();

  return () => {
    isMounted = false;
  };
}, [listsType]);



  const fetchLeaveRequestsLists = async (params = {}) => {
  const usersData = JSON.parse(localStorage.getItem("users_data") || "{}");

  const result = await getLeaveRequestsLists({
    ...params,
    employee_id: usersData.employee_id, // ✅ add this line
  });

  if (!result.status) {
    swal(result.message, false);
    return;
  }

  setDataLists(result.data);
};

  const fetchMyLeaveRequestsLists = async (params = {}) => {
    const result = await fetchMyLeavesRequests(params);

    if (!result.status) {
      swal(result.message, false);
      return;
    }

    setDataLists(result.data);
  };

  const handleSearch = () => {
    fetchLeaveRequestsLists({
      q: search,
    });
  };

 const handleSearchFilter = async (application_status: number | string, isMounted = true) => {
  setSearch("");
  const result = await getLeaveRequestsLists({
    application_status,
    employee_id: JSON.parse(localStorage.getItem("users_data") || "{}").employee_id,
  });

  if (isMounted) {
    if (result.status) {
      setDataLists(result.data);
      setApplicationStatus(application_status.toString());
    } else {
      swal(result.message, false);
    }
  }
};
  useEffect(() => {
    if (listsType === EMP_LEAVE_REQ_LISTS_TYPES.my) {
      fetchMyLeaveRequestsLists();
    } else {
      fetchLeaveRequestsLists();
    }
  }, [listsType]);

  const setFilterByAccountType = () => {
    if (listsType === EMP_LEAVE_REQ_LISTS_TYPES.my) {
      return "";
    }

    const usersData = JSON.parse(localStorage.getItem("users_data") || "{}");

    switch (usersData.account_type) {
      case ACCOUNT_TYPES.admin:
        return LEAVE_APPLICATION_STATUS.hrApproval;

      case ACCOUNT_TYPES.deptHead:
        return LEAVE_APPLICATION_STATUS.deptHeadApproval;

      case ACCOUNT_TYPES.headAdmin:
        return LEAVE_APPLICATION_STATUS.cityAdminApproval;

      default:
        return "";
    }
  };

  return (
    <FeatureWrapper>
      <div className="w-full mb-3 flex items-center justify-end gap-3">
        <TextInput
          placeholder="Search Lists"
          customClassName="!w-[250px]"
          type="text"
          name="search"
          value={search || ""}
          onChange={(value) => setSearch(value)}
          onEnter={handleSearch}
        />

        <SelectInput
          options={leaveRequestsListsFilter}
          name="application_status"
          customClassName="!w-[225px]"
          placeholder="Filter by Application Status"
          value={applicationStatus}
          onChange={(value) => handleSearchFilter(value)}
        />
      </div>

      <ListTable data={dataLists} />
    </FeatureWrapper>
  );
}

export default EmployeesLeaveRequestsFeature;
