"use client";

import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import EmployeesLeaveRequestsFeature from "@/Features/EmployeesLeaveRequests/EmployeesLeaveRequestsFeature";

import { EMP_LEAVE_REQ_LISTS_TYPES } from "@/utils/constants";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="my leaves requests" />
      <EmployeesLeaveRequestsFeature listsType={EMP_LEAVE_REQ_LISTS_TYPES.my} />
    </MainLayout>
  );
}

export default Home;
