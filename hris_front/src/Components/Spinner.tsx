import React from "react";

type SpinnerProps = {
  width?: number;
  height?: number;
  color?: string;
};
function Spinner({ width = 20, height = 20, color = "#fff" }: SpinnerProps) {
  return (
    <div className="flex justify-center items-center">
      <div
        className={`border-t-4 border-[${color}] border-solid rounded-full animate-spin`}
        style={{
          width: `${width}px`,
          height: `${height}px`,
        }}
      ></div>
    </div>
  );
}

export default Spinner;
