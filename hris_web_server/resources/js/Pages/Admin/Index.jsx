import React, { useState, useEffect } from "react";

import { usePage } from "@inertiajs/inertia-react";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";
import ChatHeadIcon from "../../components/ChatHeadIcon";
import MessageDialog from "../../components/MessageDialog";

import ProfileDetails from "../../components/organization/ProfileDetails";
import PostDetailCard from "../../components/organization/PostDetailCard";
import CreatePostCard from "../../components/organization/CreatePostCard";

import {
    createEventPost,
    getEventsLists,
    getEventsDetails,
} from "../../api/events_api";

function Index(props) {
    const { data, userSession } = usePage().props;
    const [profileData, setProfileData] = useState(null);
    const [eventsData, setEventsData] = useState([]);

    const [dialogState, setDialogState] = useState(false);
    const [dialogMessage, setDialogMessage] = useState("");

    useEffect(() => {
        setProfileData(data);
    }, []);

    useEffect(() => {
        if (!profileData) return;

        fetchPostsEvents();
    }, [profileData]);

    const onPost = async (data) => {
        if (!data.image) {
            setDialogMessage("Please select an image to upload");
            setDialogState(true);
            return;
        }

        const objData = {
            ...data,
            org_id: profileData.id,
        };

        const result = await createEventPost(objData);
        if (result.status) {
            fetchEventDetails(result.event_id);
        } else {
            setDialogMessage(result.message);
            setDialogState(true);
        }
    };

    const fetchPostsEvents = () => {
        const objData = {
            org_id: profileData.id,
            source_user_id: userSession.user_id,
        };

        getEventsLists(objData).then((res) => {
            const { status } = res;

            if (status) {
                setEventsData(res.data);
            }
        });
    };

    const fetchEventDetails = (event_id) => {
        const objData = {
            source_user_id: userSession.user_id,
            event_id,
        };

        getEventsDetails(objData).then((res) => {
            const { status } = res;

            if (status) {
                setEventsData([res.data, ...eventsData]);
            }
        });
    };

    const onCloseDialog = () => {
        setDialogState(false);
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

                <div className="org-posts">
                    <CreatePostCard onPost={onPost} />

                    {/* hide show btn for admins */}
                    {eventsData.length > 0 &&
                        eventsData.map((event, index) => (
                            <PostDetailCard
                                key={index}
                                data={event}
                                showJoinBtn={false}
                            />
                        ))}
                </div>

                {dialogState && (
                    <MessageDialog
                        onClose={onCloseDialog}
                        onConfirm={onCloseDialog}
                    >
                        {dialogMessage}
                    </MessageDialog>
                )}

                <ChatHeadIcon />
            </MainWrapper>
        </MainLayout>
    );
}

export default Index;
