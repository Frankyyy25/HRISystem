import React from "react";

function InputLabel({
  children,
  customClass = "",
}: {
  children?: React.ReactNode;
  customClass?: string;
}) {
  return (
    <label className={"text-black font-bold text-sm capitalize " + customClass}>
      {children}
    </label>
  );
}

export default InputLabel;
