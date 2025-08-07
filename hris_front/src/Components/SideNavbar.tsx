"use client";
import React from "react";
import Link from "next/link";
import Image from "next/image";
import { usePathname } from "next/navigation";

import {
  LayoutDashboard,
  UserRoundPlus,
  FileBadge,
  Users,
  FileSpreadsheet,
  ChartColumnStacked,
  Footprints,
} from "lucide-react";

const navItems = [
  {
    name: "Dashboard",
    icon: <LayoutDashboard />,
    link: "/dashboard",
  },
  {
    name: "Employees",
    icon: <Users />,
    link: "/employees",
  },
  {
    name: "Add Employee",
    icon: <UserRoundPlus />,
    link: "/add-employee",
  },
  {
    name: "Leave Application",
    icon: <FileBadge />,
    link: "/application-for-leave",
  },
  {
    name: "Leave Requests",
    icon: <FileSpreadsheet />,
    link: "/employees-leave-requests",
  },
  {
    name: "Leave Summary Report",
    icon: <ChartColumnStacked />,
    link: "/employees-leave-summary-report",
  },
  {
    name: "My Leaves Requests",
    icon: <Footprints />,
    link: "/my-leaves",
  },
];

const navItemActiveClass = "!bg-[#e7f6fe] !text-[#8F87F1] !font-bold";

type NavItemProps = {
  name: string;
  icon: React.ReactNode;
  link: string;
};
const NavItem = ({ name, icon, link }: NavItemProps) => {
  const pathname = usePathname();

  return (
    <Link
      href={link}
      className={
        "flex flex-col items-center gap-1 w-full text-[#c9c9c9] p-2 hover:bg-[#e7f6fe] hover:text-[#8F87F1] hover:font-bold" +
        (pathname === link ? ` ${navItemActiveClass}` : "")
      }
    >
      {icon}
      <span className="text-xs text-center">{name}</span>
    </Link>
  );
};

function SideNavbar() {
  return (
    <div className="absolute top-0 left-0 w-[100px] h-full bg-white shadow-md border-r-2 border-[#cfc0c0] flex flex-col items-center">
      <Link href="/" className="mt-5 mx-auto">
        <Image
          src="/images/el-salvador-logo.png"
          alt="El Salvador Logo"
          width={60}
          height={60}
          draggable={false}
        />
      </Link>

      <div className="mt-10 w-full flex flex-col gap-5 items-center">
        {navItems.map((item, index) => (
          <NavItem key={index} {...item} />
        ))}
      </div>
    </div>
  );
}

export default SideNavbar;
