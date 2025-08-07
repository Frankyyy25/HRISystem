import React, { useState } from "react";
import { TextField, InputAdornment } from "@mui/material";

import Icon from "../Icon";

function CreateCommentCard({ onCreateComment = () => {} }) {
    const searchBarStyle = {
        "& .MuiOutlinedInput-root": {
            borderRadius: "28px",
            border: "none",
            "& fieldset": {
                border: "none",
            },
            "&:hover fieldset": {
                border: "none",
            },
            "&.Mui-focused fieldset": {
                border: "none",
            },
        },
    };

    const [comment, setComment] = useState("");

    const onComment = () => {
        if (comment) {
            onCreateComment(comment);
            setComment("");
        }
    };

    return (
        <div className="comment-box" id="create-comment-box">
            <TextField
                variant="outlined"
                className="chat-box-input"
                placeholder="Tt"
                sx={searchBarStyle}
                InputProps={{
                    endAdornment: (
                        <InputAdornment position="end" onClick={onComment}>
                            <div className="eye-password">
                                <Icon type="SendOutlined" />
                            </div>
                        </InputAdornment>
                    ),
                }}
                value={comment}
                onChange={(e) => setComment(e.target.value)}
            />
        </div>
    );
}

export default CreateCommentCard;
