import React from "react";

import { getDateTimeSeparator } from "../../configs/global_helpers";

function EventCommentCard({ data }) {
    return (
        <div className="post-comment-item" id={"comment_id_" + data.comment_id}>
            <div className="comment-header">
                <p className="commenter-name">{data.author_name}</p>

                <div className="post-detail-card-head">
                    <div className="div-post-datetime-detail">
                        <span>
                            {getDateTimeSeparator(data.created_at, "date")}
                        </span>
                    </div>

                    <div className="div-post-datetime-detail">
                        <span>
                            {getDateTimeSeparator(data.created_at, "time")}
                        </span>
                    </div>
                </div>
            </div>

            <div className="comment-body">
                <div className="post-definition-body">
                    <div className="post-definition">
                        <p>{data.comment_content}</p>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default EventCommentCard;
