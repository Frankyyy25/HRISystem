import React, { useState, useEffect } from "react";
import { TextField, Button, Checkbox, InputAdornment } from "@mui/material";

import { usePage } from "@inertiajs/inertia-react";
import { delay } from "../../configs/global_helpers";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";
import ProfileDetails from "../../components/organization/ProfileDetails";
import MessageDialog from "../../components/MessageDialog";

import { getUserDetails, updateAdminDetails } from "../../api/users_api";

function Profile(props) {
    const { data, userSession } = usePage().props;
    const [profileData, setProfileData] = useState(null);

    const [firstName, setFirstName] = useState("");
    const [lastName, setLastName] = useState("");
    const [schoolID, setSchoolID] = useState("");
    const [password, setPassword] = useState("");
    const [confirmPassword, setConfirmPassword] = useState("");

    const [dialogState, setDialogState] = useState(false);
    const [dialogMessage, setDialogMessage] = useState("");

    useEffect(() => {
        setProfileData(data);
    }, []);

    useEffect(() => {
        fetchUserDetails();
    }, []);

    const fetchUserDetails = async () => {
        const obj = {
            user_id: userSession.user_id,
        };
        const result = await getUserDetails(obj);
        if (result.status) {
            const { data } = result;
            setFirstName(data.first_name);
            setLastName(data.last_name);
            setSchoolID(data.school_id);
        }
    };

    const onFormSubmit = async () => {
        const objData = {
            first_name: firstName,
            last_name: lastName,
            school_id: schoolID,
            user_id: userSession.user_id,
            password,
            confirm_password: confirmPassword,
        };

        const res = await updateAdminDetails(objData);
        if (res) {
            setDialogMessage(res.message);
            setDialogState(true);

            if (res.status) {
                delay(() => {
                    onDialogClose();
                });
            }
            fetchUserDetails();
        }
    };

    const onDialogClose = () => {
        setDialogState(false);
    };

    return (
        <MainLayout>
            <MainWrapper className="org-profile-wrapper">
                {profileData && (
                    <ProfileDetails
                        showStats={true}
                        showSendMsg={false}
                        data={profileData}
                    />
                )}

                <div className="userprofile-form-box">
                    <div className="userprofile-form-content">
                        <div className="profile-input-group">
                            <div className="auth-form-group">
                                <label className="form-group-label">
                                    Full Name
                                </label>
                                <div className="form-group-inputs-row">
                                    <TextField
                                        variant="outlined"
                                        placeholder="firstname"
                                        className="auth-input"
                                        value={firstName}
                                        onChange={(e) =>
                                            setFirstName(e.target.value)
                                        }
                                    />
                                    <TextField
                                        variant="outlined"
                                        placeholder="lastname"
                                        className="auth-input"
                                        value={lastName}
                                        onChange={(e) =>
                                            setLastName(e.target.value)
                                        }
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="profile-input-group">
                            <div className="auth-form-group">
                                <label className="form-group-label">
                                    Teacher ID No.
                                </label>
                                <div className="form-group-inputs">
                                    <TextField
                                        variant="outlined"
                                        className="auth-input"
                                        value={schoolID}
                                        onChange={(e) =>
                                            setSchoolID(e.target.value)
                                        }
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="profile-input-group">
                            <div className="auth-form-group">
                                <label className="form-group-label">
                                    Change Password
                                </label>
                                <div className="form-group-inputs-row">
                                    <TextField
                                        type="password"
                                        variant="outlined"
                                        placeholder="Password"
                                        className="auth-input"
                                        value={password}
                                        onChange={(e) =>
                                            setPassword(e.target.value)
                                        }
                                    />
                                    <TextField
                                        type="password"
                                        variant="outlined"
                                        placeholder="Confirm Password"
                                        className="auth-input"
                                        value={confirmPassword}
                                        onChange={(e) =>
                                            setConfirmPassword(e.target.value)
                                        }
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="auth-form-actions">
                            <Button
                                className="auth-form-btn black"
                                onClick={onFormSubmit}
                            >
                                Save Changes
                            </Button>
                        </div>
                    </div>
                </div>

                {dialogState && (
                    <MessageDialog
                        onClose={onDialogClose}
                        onConfirm={onDialogClose}
                    >
                        {dialogMessage}
                    </MessageDialog>
                )}
            </MainWrapper>
        </MainLayout>
    );
}

export default Profile;
