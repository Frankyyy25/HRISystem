import React, { useState, useEffect, useContext } from "react";

import { usePage } from "@inertiajs/inertia-react";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";
import ProfileDetails from "../../components/organization/ProfileDetails";

import { NotifContext } from "../../contexts/NotifContext";

import {
    AdminNotifWrapper,
    NotifItem,
    NotifContent,
    NotifMoreOptions,
} from "../../components/Notifications";
import { getNotifications } from "../../api/notifs_api";

import sampleNotifs from "../../../static/sample_notifs.json";

function Notifications(props) {
    const { notifState, setNotifData } = useContext(NotifContext);
    const { data, userSession } = usePage().props;
    const [profileData, setProfileData] = useState(null);

    useEffect(() => {
        setProfileData(data);
    }, []);

    useEffect(() => {
        if (notifState.data.length === 0) {
            fetchNotifs();
            setNotifData(notifState.data);
        }
    }, []);

    const fetchNotifs = async () => {
        const objData = {
            target_user_type: userSession.account_type,
            target_id: userSession.user_id,
        };

        const result = await getNotifications(objData);
        if (result.status) {
            if (result.data.length > 0) {
                setNotifData(result.data);
            }
        }
    };

    return (
        <MainLayout>
            <MainWrapper className="org-home-wrapper">
                {profileData && (
                    <ProfileDetails
                        showStats={true}
                        showSendMsg={false}
                        data={profileData}
                    />
                )}

                <div className="admin-notif-content">
                    <AdminNotifWrapper>
                        {notifState.data.map((notif, index) => (
                            <NotifItem key={index}>
                                <NotifContent
                                    className="admin-notif-content"
                                    title={notif.notif_title}
                                    msg={notif.notif_body}
                                />

                                <NotifMoreOptions
                                    onClick={() => console.log("oten")}
                                />
                            </NotifItem>
                        ))}
                    </AdminNotifWrapper>
                </div>
            </MainWrapper>
        </MainLayout>
    );
}

export default Notifications;
