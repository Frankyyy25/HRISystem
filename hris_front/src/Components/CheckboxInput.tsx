import { CheckboxInputProps } from "@/utils/types";

function CheckboxInput({
  name,
  customClassName,
  checked,
  onChange = () => {},
  label,
  value,
  defaultChecked,
}: CheckboxInputProps) {
  return (
    <label
      className={
        "flex items-center space-x-2 text-sm text-black " + customClassName
      }
    >
      <input
        type="checkbox"
        name={name}
        defaultChecked={defaultChecked}
        checked={checked}
        value={value}
        onChange={onChange}
        className="w-4 h-4 border border-black focus:ring-2 focus:ring-[#147dff] rounded"
      />
      <span className="capitalize">{label}</span>
    </label>
  );
}

export default CheckboxInput;
