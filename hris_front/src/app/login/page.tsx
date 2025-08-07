import React from "react";

import AuthLayout from "@/Layouts/AuthLayout";
import LoginFeature from "@/Features/Login/LoginFeature";

function Home() {
  return (
    <AuthLayout>
      <LoginFeature />
    </AuthLayout>
  );
}

export default Home;
