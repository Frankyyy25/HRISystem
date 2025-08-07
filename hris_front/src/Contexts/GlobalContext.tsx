"use client";
import React, { createContext, useContext, useState, useEffect } from "react";

import { GlobalContextType } from "@/utils/types";
import { getLocalUsersData } from "@/utils/helpers";

const GlobalContext = createContext<GlobalContextType | undefined>(undefined);
export const GlobalProvider = ({ children }: { children: React.ReactNode }) => {
  const [usersData, setUsersData] =
    useState<GlobalContextType["usersData"]>(null);

  useEffect(() => {
    getUsersData();
  }, []);

  const getUsersData = () => {
    const data = getLocalUsersData();

    setUsersData(data);
    return data;
  };

  const exports = {
    usersData,
    setUsersData,
    getUsersData,
  };
  return (
    <GlobalContext.Provider value={exports}>{children}</GlobalContext.Provider>
  );
};

export const useGlobalContext = () => {
  const context = useContext(GlobalContext);
  if (!context) {
    throw new Error("useGlobalContext must be used within a GlobalProvider");
  }
  return context;
};
