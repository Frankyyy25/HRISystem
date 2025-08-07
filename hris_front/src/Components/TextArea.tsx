import { TextInputProps } from "@/utils/types";

function TextArea({
  name,
  customClassName,
  placeholder,
  value,
  disabled = false,
  rows = 4,
  onChange,
  onEnter,
}: TextInputProps) {
  const handleKeyDown = (e: React.KeyboardEvent<HTMLTextAreaElement>) => {
    if (e.key === "Enter" && onEnter) {
      onEnter();
    }
  };

  return (
    <textarea
      name={name}
      placeholder={placeholder}
      className={
        "p-2 text-black text-sm w-full placeholder-gray-400 border border-black focus:border-[#147dff] focus:outline-none rounded resize-none " +
        customClassName
      }
      value={value}
      onChange={onChange ? (e) => onChange(e.target.value) : undefined}
      disabled={disabled}
      rows={rows}
      onKeyDown={handleKeyDown}
    />
  );
}

export default TextArea;
