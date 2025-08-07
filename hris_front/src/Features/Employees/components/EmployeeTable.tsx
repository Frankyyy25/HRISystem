"use client";
import React from "react";
import { DataGrid, GridColDef, GridRowsProp } from "@mui/x-data-grid";

import { EmployeeTableProps } from "../types";

import Link from "next/link";

function EmployeeTable({ data }: EmployeeTableProps) {
  const columns: GridColDef[] = [
    {
      field: "id",
      headerName: "ID",
      flex: 1,
    },
    { field: "full_name", headerName: "Fullname", flex: 1 },
    { field: "mobile_no", headerName: "Mobile No.", flex: 1 },
    { field: "position", headerName: "Position", flex: 1 },
    { field: "department", headerName: "Department", flex: 1 },
    {
      field: "action",
      headerName: "Actions",
      renderCell: (params) => (
        <div className="flex flex-row gap-2 items-center justify-center h-full">
          <Link
            className={`text-white p-1 bg-[#033A50] text-xs flex items-center justify-center tracking-widest font-bold w-full rounded cursor-pointer hover:bg-[#1a6bd7]`}
            href={`/employee/${params.row.id}`}
          >
            View/Edit
          </Link>

          <Link
            className={`text-white p-1 bg-[#033A50] text-xs flex items-center justify-center tracking-widest font-bold w-full rounded cursor-pointer
              ${
                params.row.has_account == 1
                  ? "pointer-events-none opacity-50 !cursor-not-allowed"
                  : "hover:bg-[#1a6bd7]"
              }`}
            href={`/account-assign/${params.row.id}`}
          >
            Assign Account
          </Link>
        </div>
      ),
      flex: 1,
    },
  ];

  const rows: GridRowsProp = data as GridRowsProp;

  return (
    <div>
      <DataGrid rows={rows} columns={columns} />
    </div>
  );
}

export default EmployeeTable;
