import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import ApplicationForLeaveFeature from "@/Features/ApplicationForLeave/ApplicationForLeaveFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar pageTitle="application for leave" />
      <ApplicationForLeaveFeature />
    </MainLayout>
  );
}

export default Home;
