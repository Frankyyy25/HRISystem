import { TextInputProps } from "@/utils/types";

function TextInput({
  name,
  customClassName,
  placeholder,
  type = "text",
  value,
  multiple = false,
  disabled = false,
  defaultValue,
  accept,
  onChange,
  onClick,
  onEnter,
}: TextInputProps) {
  const isFileClass = type === "file" ? " cursor-pointer" : "";

  const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === "Enter" && onEnter) {
      onEnter();
    }
  };

  return (
    <input
      type={type}
      name={name}
      placeholder={placeholder}
      className={
        "p-2 text-black text-sm w-full placeholder-gray-400 border border-black focus:border-[#147dff] focus:outline-none rounded " +
        customClassName +
        isFileClass
      }
      value={value}
      onChange={onChange ? (e) => onChange(e.target.value) : undefined}
      onClick={onClick}
      multiple={multiple}
      disabled={disabled}
      defaultValue={defaultValue}
      onKeyDown={handleKeyDown}
      accept={type === "file" ? accept : undefined}
    />
  );
}

export default TextInput;
