import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import AccountAssignFeature from "@/Features/AccountAssign/AccountAssignFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar showBackButton={true} pageTitle="Assign an account to the employee" />
      <AccountAssignFeature />
    </MainLayout>
  );
}

export default Home;
