import React from "react";

import SideNavbar from "@/Components/SideNavbar";

type MainLayoutProps = {
  children: React.ReactNode;
  showSidebar?: boolean;
};
function MainLayout({ children, showSidebar = true }: MainLayoutProps) {
  return (
    <div className="min-h-screen relative">
      {showSidebar && <SideNavbar />}
      <div className={showSidebar ? "pl-[100px]" : ""}>{children}</div>
    </div>
  );
}

export default MainLayout;
