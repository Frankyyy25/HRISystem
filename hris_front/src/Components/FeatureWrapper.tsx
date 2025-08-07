import React from "react";

function FeatureWrapper({
  children,
  childrenCustomClass = "",
}: {
  children: React.ReactNode;
  childrenCustomClass?: string;
}) {
  return (
    <div className="p-5 pt-3">
      <div
        className={`bg-white min-h-screen rounded-md shadow-lg p-3 ${childrenCustomClass}`}
      >
        {children}
      </div>
    </div>
  );
}

export default FeatureWrapper;
