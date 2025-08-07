import MainLayout from "@/Layouts/MainLayout";
import TopNavbar from "@/Components/TopNavbar";
import SettingsFeature from "@/Features/Settings/SettingsFeature";

function Home() {
  return (
    <MainLayout>
      <TopNavbar showBackButton={true} pageTitle="profile settings" />
      <SettingsFeature />
    </MainLayout>
  );
}

export default Home;
