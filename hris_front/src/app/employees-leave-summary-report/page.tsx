import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import EmployeesLeaveSummaryReportFeature from "@/Features/EmployeesLeaveSummaryReport/EmployeesLeaveSummaryReportFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="leaves summary report" />
      <EmployeesLeaveSummaryReportFeature />
    </MainLayout>
  );
}

export default Home;
