"use client";
import React, { createContext, useContext, useState } from "react";

type DatePickerContextType = {
  show: boolean;
  setShow: (state: boolean) => void;
  selectedDate: Date | null;
  setSelectedDate: (date: Date | null) => void;
};

const DatePickerContext = createContext<DatePickerContextType | undefined>(
  undefined
);

type DatePickerProviderProps = {
  children: React.ReactNode;
};
export const DatePickerProvider = ({ children }: DatePickerProviderProps) => {
  const [show, setShow] = useState(false);
  const [selectedDate, setSelectedDate] = useState<Date | null>(null);

  const exports = {
    show,
    setShow,
    selectedDate,
    setSelectedDate,
  };
  return (
    <DatePickerContext.Provider value={exports}>
      {children}
    </DatePickerContext.Provider>
  );
};

export const useDatePickerContext = () => {
  const context = useContext(DatePickerContext);
  if (!context) {
    throw new Error(
      "use DatePickerContext must be used within a  DatePickerProvider"
    );
  }
  return context;
};
