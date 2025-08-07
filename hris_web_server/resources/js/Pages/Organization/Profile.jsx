import React, { useEffect, useState } from "react";
import { Inertia } from "@inertiajs/inertia";

import { usePage } from "@inertiajs/inertia-react";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";
import ChatHeadIcon from "../../components/ChatHeadIcon";

import ProfileDetails from "../../components/organization/ProfileDetails";
import PostDetailCard from "../../components/organization/PostDetailCard";

import { getEventsLists } from "../../api/events_api";
import { createConvo } from "../../api/convo_api";

function Profile(props) {
    const { org_id, data, userSession } = usePage().props;
    const [profileData, setProfileData] = useState(null);
    const [eventsData, setEventsData] = useState([]);
    const [showJoin, setShowJoin] = useState(true);

    useEffect(() => {
        setProfileData(data);

        fetchPostsEvents();

        if (userSession.account_type != 1) {
            setShowJoin(false);
        }
    }, []);

    const fetchPostsEvents = () => {
        const objData = {
            org_id,
            source_user_id: userSession.user_id,
        };

        getEventsLists(objData).then((res) => {
            const { status } = res;

            if (status) {
                setEventsData(res.data);
            }
        });
    };

    const onSendMessage = async () => {
        const objData = {
            source_user_id: userSession.user_id,
            target_user_id: profileData.user_id,
        };

        const result = await createConvo(objData);

        if (result.status) {
            Inertia.visit(result.redirect);
        }
    };

    return (
        <MainLayout>
            <MainWrapper className="org-home-wrapper">
                {profileData && (
                    <ProfileDetails
                        data={profileData}
                        onSendMessage={onSendMessage}
                    />
                )}

                <div className="org-posts">
                    {eventsData.length > 0 &&
                        eventsData.map((event, index) => (
                            <PostDetailCard
                                key={index}
                                data={event}
                                showJoinBtn={showJoin}
                            />
                        ))}
                </div>

                <ChatHeadIcon />
            </MainWrapper>
        </MainLayout>
    );
}

export default Profile;
