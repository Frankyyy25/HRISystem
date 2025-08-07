"use client";
import React, { useEffect, useState } from "react";

import FeatureWrapper from "@/Components/FeatureWrapper";
import TextInput from "@/Components/TextInput";
import SummaryTable from "./components/SummaryTable";

import { swal } from "@/utils/helpers";
import { SummaryTableProps } from "./types";
import { getLeavesSummaryReport } from "@/services/employees";

function EmployeesLeaveSummaryReportFeature() {
  const [dataLists, setDataLists] = useState<SummaryTableProps["data"]>([]);
  const [isOwnerFlg, setIsOwnerFlag] = useState<boolean>(false);
  const [search, setSearch] = useState<string | null>(null);

  useEffect(() => {
    fetchLeavesSummaryReport();
  }, []);

  const fetchLeavesSummaryReport = async (params = {}) => {
    const result = await getLeavesSummaryReport(params);

    if (!result.status) {
      swal(result.message, false);
      return;
    }

    setIsOwnerFlag(result?.is_owner_flg as boolean);
    setDataLists(result.data);
  };

  const handleSearch = () => {
    fetchLeavesSummaryReport({
      q: search,
    });
  };

  return (
    <FeatureWrapper>
      {!isOwnerFlg && (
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
        </div>
      )}

      <SummaryTable data={dataLists} />
    </FeatureWrapper>
  );
}

export default EmployeesLeaveSummaryReportFeature;
