"use client";
import React from "react";
import { DataGrid, GridColDef, GridRowsProp } from "@mui/x-data-grid";

import { ListTableProps } from "../types";

import Link from "next/link";

function ListTable({ data }: ListTableProps) {
  const columns: GridColDef[] = [
    { field: "leave_request_id", headerName: "Request ID", flex: 0 },
    {
      field: "employee_fullname",
      headerName: "Employee Fullname",
      flex: 1,
      renderCell: (params) => (
        <Link
          className="text-blue-600 hover:underline underline"
          href={`/employee/${params.row.employee_id}`}
        >
          {params.row.employee_fullname}
        </Link>
      ),
    },
    { field: "commutation_txt", headerName: "Commutation", flex: 0.5 },
    { field: "leave_type_txt", headerName: "Leave Type", flex: 0.5 },
    {
      field: "application_status_txt",
      headerName: "Application Status",
      flex: 1,
    },
    { field: "with_pay_flg_txt", headerName: "With Pay", flex: 0.5 },
    { field: "date_filed", headerName: "Date Filed", flex: 1 },
    {
      field: "action",
      headerName: "Actions",
      renderCell: (params) => (
        <div className="flex flex-row gap-2 items-center justify-center h-full">
          <Link
            className={`text-white p-1 bg-[#033A50] text-xs flex items-center justify-center tracking-widest font-bold w-[150px] rounded cursor-pointer hover:bg-[#1a6bd7]`}
            href={`/view-leave-request/${params.row.leave_request_id}`}
          >
            View
          </Link>
        </div>
      ),
      flex: 1,
      sortable: false,
    },
  ];

  const rows: GridRowsProp = data as GridRowsProp;

  return (
    <div>
      <DataGrid
        rows={rows}
        columns={columns}
        getRowId={(row) => row.leave_request_id}
      />
    </div>
  );
}

export default ListTable;
