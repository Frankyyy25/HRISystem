import React, { useEffect, useState } from "react";
import { usePage } from "@inertiajs/inertia-react";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";

import PostDetailCard from "../../components/organization/PostDetailCard";
import EventCommentCard from "../../components/organization/EventCommentCard";
import CreateCommentCard from "../../components/organization/CreateCommentCard";

import { delay } from "../../configs/global_helpers";

import {
    getEventsDetails,
    getEventComments,
    onCreateCommentEvent,
    getEventCommentDetails,
} from "../../api/events_api";

function PostDetails(props) {
    const { event_id, userSession } = usePage().props;
    const [eventsData, setEventsData] = useState(null);
    const [eventComments, setEventComments] = useState([]);
    const [showJoin, setShowJoin] = useState(true);

    useEffect(() => {
        fetchPostsEvents();
        fetctEventComments();

        if (userSession.account_type != 1) {
            setShowJoin(false);
        }
    }, []);

    const fetchPostsEvents = () => {
        const objData = {
            source_user_id: userSession.user_id,
            event_id,
        };

        getEventsDetails(objData).then((res) => {
            const { status } = res;

            if (status) {
                setEventsData(res.data);
            }
        });
    };

    const fetctEventComments = () => {
        const objData = {
            event_id,
        };

        getEventComments(objData).then((res) => {
            const { status } = res;

            if (status) {
                setEventComments(res.data);
            }
        });
    };

    const onCreateComment = async (comment) => {
        const objData = {
            comment_content: comment,
            source_user_id: userSession.user_id,
            event_id,
        };

        const result = await onCreateCommentEvent(objData);
        if (result.status) {
            fetchCommentDetails(result.comment_id);
        }
    };

    const fetchCommentDetails = async (comment_id) => {
        const objData = {
            comment_id,
            source_user_id: userSession.user_id,
        };

        const result = await getEventCommentDetails(objData);
        if (result.status) {
            setEventComments([result.data, ...eventComments]);

            delay(() => {
                const element = document.getElementById(
                    `comment_id_${comment_id}`
                );

                if (element) {
                    element.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            }, 100);
        }
    };

    return (
        <MainLayout>
            <MainWrapper className="post-details-wrapper">
                {eventsData && (
                    <PostDetailCard
                        showCommentBtn={false}
                        showJoinBtn={showJoin}
                        data={eventsData}
                    />
                )}

                <div className="post-comments-wrapper">
                    <div className="post-comment-list">
                        {eventComments.length > 0 &&
                            eventComments.map((comment, index) => (
                                <EventCommentCard key={index} data={comment} />
                            ))}
                    </div>

                    <CreateCommentCard onCreateComment={onCreateComment} />
                </div>
            </MainWrapper>
        </MainLayout>
    );
}

export default PostDetails;
