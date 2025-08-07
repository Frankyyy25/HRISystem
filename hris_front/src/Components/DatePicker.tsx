"use client";
import { useState } from "react";

import { LocalizationProvider } from "@mui/x-date-pickers";
import { AdapterDateFns } from "@mui/x-date-pickers/AdapterDateFns";
import { StaticDatePicker } from "@mui/x-date-pickers/StaticDatePicker";

import { DatePickerProps } from "@/utils/types";

function DatePicker({ onDateSelect, onCancel }: DatePickerProps) {
  const [selected, setSelected] = useState<Date | null>(null);

  const handleDateChange = (date: Date) => {
    setSelected(date);
    onDateSelect?.(date);
  };

  return (
    <div className="fixed inset-0 backdrop-blur-[1px] flex items-center justify-center z-50">
      <div className="bg-white p-6 rounded-xl shadow-xl">
        <LocalizationProvider dateAdapter={AdapterDateFns}>
          <StaticDatePicker
            value={selected}
            onAccept={(value) => handleDateChange(value as Date)}
            onClose={onCancel}
          />
        </LocalizationProvider>
      </div>
    </div>
  );
}

export default DatePicker;
