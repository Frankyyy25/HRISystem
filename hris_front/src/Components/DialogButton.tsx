import React from "react";
import { CommonButtonProps } from "@/utils/types";

function DialogButton({
  children,
  onClick = () => {},
  customClassName = "",
}: CommonButtonProps) {
  return (
    <button
      className={`flex flex-row items-center justify-center bg-[#C68EFD] text-white rounded-sm text-sm h-7 w-24 cursor-pointer ${customClassName}`}
      onClick={onClick}
    >
      {children}
    </button>
  );
}

export default DialogButton;
