import React from "react";
import { ButtonCommonProps } from "@/utils/types";

function Button({
  children,
  onClick = () => {},
  className = "",
  type = "button",
  title = "",
}: ButtonCommonProps) {
  return (
    <button
      className={`text-white p-1 bg-[#033A50] tracking-widest font-bold hover:bg-[#1a6bd7] hover:font-bold w-full rounded cursor-pointer ${className}`}
      type={type}
      onClick={onClick}
      title={title}
    >
      {children}
    </button>
  );
}

export default Button;
