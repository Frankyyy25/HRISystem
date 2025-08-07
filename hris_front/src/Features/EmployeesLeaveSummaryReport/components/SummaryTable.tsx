"use client";
import React from "react";
import { DataGrid, GridColDef, GridRowsProp } from "@mui/x-data-grid";

import { SummaryTableProps } from "../types";

import Link from "next/link";

function SummaryTable({ data }: SummaryTableProps) {
  const columns: GridColDef[] = [
    {
      field: "full_name",
      headerName: "Fullname",
      flex: 1,
      renderCell: (params) => (
        <Link
          className="text-blue-600 hover:underline underline"
          href={`/employee/${params.row.employee_id}`}
        >
          {params.row.full_name}
        </Link>
      ),
    },
    { field: "leave_credits", headerName: "Credits Balance", flex: 1 },
    { field: "total_vl_leaves", headerName: "Vacation Leaves", flex: 1 },
    {
      field: "total_mfl_leaves",
      headerName: "Mandatory/Forced Leaves",
      flex: 1,
    },
    { field: "total_sl_leaves", headerName: "Sick Leaves", flex: 1 },
    { field: "total_ml_leaves", headerName: "Maternity Leaves", flex: 1 },
    { field: "total_pl_leaves", headerName: "Paternity Leaves", flex: 1 },
    { field: "total_spl_leaves", headerName: "Solo Privilege Leaves", flex: 1 },
    { field: "total_solo_leaves", headerName: "Solo Parent Leaves", flex: 1 },
    { field: "total_study_leaves", headerName: "Study Leaves", flex: 1 },
    { field: "total_vawc_leaves", headerName: "VAWC Leaves", flex: 1 },
    {
      field: "total_rehab_leaves",
      headerName: "Rehab Privilege Leaves",
      flex: 1,
    },
    { field: "total_slbw_leaves", headerName: "SLBW Leaves", flex: 1 },
    {
      field: "total_emergency_leaves",
      headerName: "Special Emergency Leaves",
      flex: 1,
    },
    { field: "total_adoption_leaves", headerName: "Adoption Leaves", flex: 1 },
    { field: "total_other_leaves", headerName: "Other Leaves", flex: 1 },
  ];

  const rows: GridRowsProp = data as GridRowsProp;

  return (
    <div>
      <DataGrid
        rows={rows}
        columns={columns}
        getRowId={(row) => row.employee_id}
        sx={{
          // Wrap header text
          "& .MuiDataGrid-columnHeaderTitle": {
            whiteSpace: "normal",
            lineHeight: "1.2rem",
            wordBreak: "break-word",
          },
          "& .MuiDataGrid-columnHeader": {
            alignItems: "start",
          },

          // Wrap cell text
          "& .MuiDataGrid-cell": {
            whiteSpace: "normal",
            lineHeight: "1rem",
            wordBreak: "break-word",
          },
        }}
      />
    </div>
  );
}

export default SummaryTable;
