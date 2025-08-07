import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import EmployeesFeature from "@/Features/Employees/EmployeesFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="employees" />
      <EmployeesFeature />
    </MainLayout>
  );
}

export default Home;
