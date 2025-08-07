import React, { useState, useEffect } from "react";
import { Link } from "@inertiajs/inertia-react";
import { usePage } from "@inertiajs/inertia-react";

import {
    getDateTimeSeparator,
    previewImage,
} from "../../configs/global_helpers";

import Icon from "../Icon";

import { onEventReaction, onJoinEvent } from "../../api/events_api";

function PostDetailCard({ showCommentBtn = true, showJoinBtn = true, data }) {
    const { event_id, userSession } = usePage().props;
    const [postDetail, setPostDetail] = useState(null);

    useEffect(() => {
        setPostDetail(data);
    }, [data]);

    if (!postDetail) {
        return null;
    }

    const handleEventReaction = (user_reaction) => {
        if (postDetail.user_reaction == user_reaction) return;

        setPostDetail((prev) => {
            return {
                ...prev,
                user_reaction,
            };
        });

        const objData = {
            source_user_id: userSession.user_id,
            event_id: postDetail.id,
            reaction_type: user_reaction,
        };
        onEventReaction(objData);
    };

    const handleJoinEvent = (join_flg) => {
        setPostDetail((prev) => {
            return {
                ...prev,
                join_flg,
            };
        });

        const objData = {
            source_user_id: userSession.user_id,
            event_id: postDetail.id,
        };

        onJoinEvent(objData);
    };

    const goToCommentBox = () => {
        document.getElementById("create-comment-box").scrollIntoView({
            behavior: "smooth",
            block: "center",
        });
    };

    return (
        <div className="post-detail-card">
            <div className="post-detail-content">
                <div className="post-detail-card-head">
                    <div className="div-post-datetime-detail">
                        <span>
                            {getDateTimeSeparator(
                                postDetail.created_at,
                                "date"
                            )}
                        </span>
                    </div>

                    <div className="div-post-datetime-detail">
                        <span>
                            {getDateTimeSeparator(
                                postDetail.created_at,
                                "time"
                            )}
                        </span>
                    </div>
                </div>

                <div className="post-detail-card-body">
                    <p className="post-title">{postDetail.event_title}</p>
                    <div className="post-definition-body">
                        <div className="post-definition">
                            {postDetail.event_description}
                        </div>
                    </div>
                    <div className="post-image-gallery">
                        <img
                            src={postDetail.image}
                            alt="profile_account_icon"
                            onClick={() => previewImage(postDetail.image)}
                        />
                    </div>
                </div>

                <div className="post-detail-footer">
                    <div className="like-dislike-buttons">
                        <Icon
                            type="ThumbUpAltOutlined"
                            className={
                                postDetail.user_reaction == 1 ? "like-icon" : ""
                            }
                            onClick={() => handleEventReaction(1)}
                        />
                        <Icon
                            type="ThumbDownAltOutlined"
                            className={
                                postDetail.user_reaction == 2
                                    ? "dislike-icon"
                                    : ""
                            }
                            onClick={() => handleEventReaction(2)}
                        />
                    </div>

                    <div className="post-comment-join-btns">
                        {showCommentBtn && (
                            <Link
                                className="post-btn comment"
                                href={
                                    "/organization/post-details/" +
                                    postDetail.id
                                }
                            >
                                <span>Comment</span>
                            </Link>
                        )}
                        {!showCommentBtn && (
                            <div
                                className="post-btn comment"
                                onClick={goToCommentBox}
                            >
                                <span>Comment</span>
                            </div>
                        )}
                        {showJoinBtn && postDetail.join_flg === null && (
                            <div
                                className="post-btn join"
                                onClick={handleJoinEvent}
                            >
                                <span>Join</span>
                            </div>
                        )}

                        {showJoinBtn && postDetail.join_flg !== null && (
                            <div className="post-btn join not-allowed">
                                <span>Already Joined</span>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}

export default PostDetailCard;
