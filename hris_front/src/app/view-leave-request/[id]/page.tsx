import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import ViewLeaveRequestFeature from "@/Features/ViewLeaveRequest/ViewLeaveRequestFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="leave request details" pathToBack="/employees-leave-requests" showBackButton={true} />
      <ViewLeaveRequestFeature />
    </MainLayout>
  );
}

export default Home;
