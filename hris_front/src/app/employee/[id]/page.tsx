"use client";
import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import AddEmployeeFeature from "@/Features/AddEmployee/AddEmployeeFeature";
import { DatePickerProvider } from "@/Features/AddEmployee/contexts/DatePickerContext";
import { AddEmployeeProvider } from "@/Features/AddEmployee/contexts/AddEmployeeContext";

import { useParams } from "next/navigation";

function Home() {
  const params = useParams();
  const employeeId = params.id ? String(params.id) : "";

  return (
    <DatePickerProvider>
      <AddEmployeeProvider>
        <MainLayout>
          <TopNavbar showBackButton={true} pageTitle="employee details" />
          <AddEmployeeFeature employeeId={employeeId} />
        </MainLayout>
      </AddEmployeeProvider>
    </DatePickerProvider>
  );
}

export default Home;
