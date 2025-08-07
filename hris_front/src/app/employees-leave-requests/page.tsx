import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import EmployeesLeaveRequestsFeature from "@/Features/EmployeesLeaveRequests/EmployeesLeaveRequestsFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="employees leave requests" />
      <EmployeesLeaveRequestsFeature />
    </MainLayout>
  );
}

export default Home;
