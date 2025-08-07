import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import AddEmployeeFeature from "@/Features/AddEmployee/AddEmployeeFeature";
import { DatePickerProvider } from "@/Features/AddEmployee/contexts/DatePickerContext";
import { AddEmployeeProvider } from "@/Features/AddEmployee/contexts/AddEmployeeContext";

function page() {
  return (
    <DatePickerProvider>
      <AddEmployeeProvider>
        <MainLayout>
          <TopNavbar pageTitle="add employee" />
          <AddEmployeeFeature />
        </MainLayout>
      </AddEmployeeProvider>
    </DatePickerProvider>
  );
}

export default page;
