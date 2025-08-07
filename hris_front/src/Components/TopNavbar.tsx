"use client";
import React from "react";
import { useRouter } from "next/navigation";

import Image from "next/image";
import Link from "next/link";
import { Bell, LogOut, ArrowLeft } from "lucide-react";

import { TopNavbarProps } from "@/utils/types";
import { useGlobalContext } from "@/Contexts/GlobalContext";
import { reloadPage } from "@/utils/helpers";

function TopNavbar({
  pageTitle = "page title",
  showBackButton = false,
  pathToBack = null,
}: TopNavbarProps) {
  const { usersData } = useGlobalContext();
  const router = useRouter();

  const handleBackNavigation = () => {
    if (!pathToBack) {
      router.back();
      return;
    }

    router.push(pathToBack);
  };

  return (
    <div className="w-full bg-white h-13 shadow-m p-5 pt-3 flex flex-row items-center justify-between">
      <div className="flex flex-row items-center gap-3">
        {showBackButton && (
          <button
            className="cursor-pointer font-bold"
            onClick={handleBackNavigation}
          >
            <ArrowLeft size={18} />
          </button>
        )}

        <p className="font-bold capitalize text-lg">{pageTitle}</p>
      </div>

      <div className="flex flex-row items-center gap-5 p-2">
        <button className="bg-[#e7f6fe] p-2 rounded-full cursor-pointer hover:text-[#8F87F1] hover:font-bold">
          <Bell size={18} />
        </button>

        <Link
          href="/settings"
          className="flex flex-row items-center gap-2 hover:text-[#8F87F1] hover:font-bold"
        >
          <Image
            alt="user profile image"
            src="/globe.svg"
            width={25}
            height={25}
          />

          <p className="text-sm font-bold">{usersData?.email || ""}</p>
        </Link>

        <button
          className="p-2 cursor-pointer border-l-2 border-l-black hover:text-[#8F87F1] hover:font-bold"
          onClick={() => reloadPage(0, true, "/login")}
        >
          <LogOut size={18} />
        </button>
      </div>
    </div>
  );
}

export default TopNavbar;
