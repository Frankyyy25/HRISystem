import React from "react";

function InputWrapper({
  children,
  customClass = "",
}: {
  children: React.ReactNode;
  customClass?: string;
}) {
  return <div className={"flex flex-col gap-2 " + customClass}>{children}</div>;
}

export default InputWrapper;
