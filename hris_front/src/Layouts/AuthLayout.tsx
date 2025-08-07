import React from "react";

type AuthLayoutProps = {
  children: React.ReactNode;
};
function AuthLayout({ children }: AuthLayoutProps) {
  return (
    <div
      className="h-screen w-full bg-gradient-to-b text-white p-1"
      style={{
        backgroundImage: "linear-gradient(180deg, #000B84 0%, #046220 73.56%)",
      }}
    >
      {children}
    </div>
  );
}

export default AuthLayout;
