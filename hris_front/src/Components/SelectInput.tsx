import { SelectInputProps } from "@/utils/types";

function SelectInput({
  name,
  customClassName,
  value,
  onChange,
  onClick,
  options,
  placeholder,
  defaultValue,
}: SelectInputProps) {
  return (
    <select
      name={name}
      value={value}
      onChange={onChange ? (e) => onChange(e.target.value) : undefined}
      onClick={onClick}
      className={
        "p-2 text-black text-sm w-full placeholder-gray-400 border border-black focus:border-[#147dff] focus:outline-none rounded " +
        customClassName
      }
      defaultValue={defaultValue}
    >
      {placeholder && (
        <option value="" disabled hidden>
          {placeholder}
        </option>
      )}
      {options.map((option) => (
        <option key={option.value} value={option.value}>
          {option.label}
        </option>
      ))}
    </select>
  );
}

export default SelectInput;
