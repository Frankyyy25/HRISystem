"use client";
import React, { createContext, useContext, useState } from "react";

import { GetEmployeeDetailsResponse } from "@/utils/types";
import { AddEmployeeContextType } from "../types";

const AddEmployeeContext = createContext<AddEmployeeContextType | undefined>(
  undefined
);

export const AddEmployeeProvider = ({
  children,
}: {
  children: React.ReactNode;
}) => {
  const [empData, setEmpData] = useState<
    GetEmployeeDetailsResponse["data"] | null
  >(null);
  const [loading, setLoading] = useState<boolean>(false);

  const exports = {
    empData,
    setEmpData,
    loading,
    setLoading,
  };

  return (
    <AddEmployeeContext.Provider value={exports}>
      {children}
    </AddEmployeeContext.Provider>
  );
};

export const useAddEmployeeContext = () => {
  const context = useContext(AddEmployeeContext);
  if (!context) {
    throw new Error(
      "use AddEmployeeContext must be used within a  AddEmployeeProvider"
    );
  }
  return context;
};
