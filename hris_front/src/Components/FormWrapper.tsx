import { FormWrapperProps } from "@/utils/types";

function FormWrapper({
  children,
  autoComplete = "off",
  customClassName = "",
  onSubmit = () => {},
}: FormWrapperProps) {
  return (
    <form
      className={"flex flex-col gap-4 " + customClassName}
      autoComplete={autoComplete}
      onSubmit={onSubmit}
    >
      {children}
    </form>
  );
}

export default FormWrapper;
