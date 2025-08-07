"use client";
import React, { useEffect, useState } from "react";

import { useParams, useRouter } from "next/navigation";

import FeatureWrapper from "@/Components/FeatureWrapper";
import FormWrapper from "@/Components/FormWrapper";
import InputLabel from "@/Components/InputLabel";
import InputWrapper from "@/Components/InputWrapper";
import TextInput from "@/Components/TextInput";
import TextArea from "@/Components/TextArea";
import Button from "@/Components/Button";
import DeclineDialog from "./components/DeclineDialog";
import ImageModal from "@/Components/ImageModal";

import {
  GetLeaveRequestsDetailsResponse,
  UpdateLeaveRequestStatusPayload,
} from "@/utils/types";
import {
  getLeaveRequestDetails,
  updateLeaveRequestStatus,
  cancelLeaveRequest,
} from "@/services/employees";
import { swal, swal_confirm, getAccountType } from "@/utils/helpers";
import {
  LEAVE_REQUEST_APPROVE_TYPE,
  LEAVE_APPLICATION_STATUS_STYLE,
  LEAVE_APPLICATION_STATUS,
  ACCOUNT_TYPES,
} from "@/utils/constants";

function ViewLeaveRequestFeature() {
  const params = useParams();
  const router = useRouter();

  const leaveRequestId = params.id as unknown as number;

  const [data, setData] = useState<
    GetLeaveRequestsDetailsResponse["data"] | null
  >(null);
  const [isOwnerFlg, setIsOwnerFlg] = useState<boolean>(false);
  const [declineReason, setDeclineReason] = useState("");
  const [isDecline, setIsDecline] = useState(false);
  const [showAttachment, setShowAttachment] = useState(false);
  const [accountType, setAccountType] = useState<number | null>(null);
  const [isSuperAccount, setIsSuperAccount] = useState<boolean>(false);

  const supperAccounts = [
    ACCOUNT_TYPES.admin,
    ACCOUNT_TYPES.deptHead,
    ACCOUNT_TYPES.headAdmin,
  ];

  useEffect(() => {
    fetchLeaveRequestDetails();

    setAccountType(getAccountType());
  }, [leaveRequestId]);

  useEffect(() => {
    if (!accountType) return;

    setIsSuperAccount(
      supperAccounts.includes(accountType as (typeof supperAccounts)[number])
    );
  }, [accountType]);

  const fetchLeaveRequestDetails = async () => {
    if (!leaveRequestId) return;

    const result = await getLeaveRequestDetails(leaveRequestId);

    if (!result.status) {
      swal(result.message, false);
      setTimeout(() => {
        location.replace("/employees-leave-requests");
      }, 1500);
      return;
    }

    setData(result.data);
    setIsOwnerFlg(result?.is_owner_flg as boolean);
  };

  const handleDeclineDialog = (type: number) => {
    if (type === 0) {
      closeDeclineDialog();
      return;
    }

    setIsDecline(true);
    handleLeaveRequestStatus(LEAVE_REQUEST_APPROVE_TYPE.decline);
  };

  const handleLeaveRequestStatus = async (approve_type: number) => {
    const conf = await swal_confirm("Are you sure you want to proceed?");
    if (!conf) return;

    const payload: UpdateLeaveRequestStatusPayload = {
      leave_request_id: leaveRequestId,
      approve_type: approve_type,
    };

    if (approve_type === LEAVE_REQUEST_APPROVE_TYPE.decline) {
      payload.decline_reason = declineReason;
    }

    const result = await updateLeaveRequestStatus(payload);

    swal(result.message, result.status);

    if (isDecline) {
      closeDeclineDialog();
    }

    if (result.status) {
      setTimeout(() => {
        location.reload();
      }, 2500);
    }
  };

  const closeDeclineDialog = () => {
    setIsDecline(false);
  };

  const handleCancelLeaveRequest = async () => {
    const conf = await swal_confirm(
      "Do you want to continue?",
      "You cannot undo this action."
    );
    if (!conf) return;

    const payload = {
      leave_request_id: leaveRequestId,
    };
    const result = await cancelLeaveRequest(payload);
    swal(result.message, result.status);

    if (result.status) {
      setTimeout(() => {
        location.reload();
      }, 2500);
    }
  };

  if (!data) return null;

  const status = data?.application_status as number;
  const style = LEAVE_APPLICATION_STATUS_STYLE[status] ?? {
    text: "text-black",
    bg: "bg-gray-200",
  };

  const notAllowedStatuses = [
    LEAVE_APPLICATION_STATUS.cancelled,
    LEAVE_APPLICATION_STATUS.approved,
    LEAVE_APPLICATION_STATUS.declined,
  ] as number[];

  return (
    <FeatureWrapper>
      <div className="pb-3 w-full flex items-center justify-between">
        <h1 className="font-bold">{data?.employee_fullname}</h1>
        <h1
          className={`inline-block px-2 py-1 text-sm font-bold ${style.text} ${style.bg} rounded-full`}
          title="application status"
        >
          {data?.application_status_txt}
        </h1>
      </div>
      <FormWrapper
        onSubmit={(e: React.FormEvent<HTMLFormElement>) => e.preventDefault()}
      >
        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>leave request ID</InputLabel>
            <TextInput
              name="leave_request_id"
              disabled={true}
              value={data?.leave_request_id}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>Date Filed</InputLabel>
            <TextInput
              name="date_filed"
              disabled={true}
              value={data?.date_filed}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>is with pay?</InputLabel>
            <TextInput
              name="with_pay_flg"
              disabled={true}
              value={data?.with_pay_flg_txt}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>no. of total days</InputLabel>
            <TextInput
              name="total_days"
              disabled={true}
              value={data?.total_days}
            />
          </InputWrapper>
        </div>

        <div className="pb-3">
          <InputWrapper>
            <InputLabel>commutation</InputLabel>
            <TextInput
              name="commutation"
              disabled={true}
              value={data?.commutation_txt}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>type of leave</InputLabel>
            <TextInput
              name="leave_type"
              disabled={true}
              value={data?.leave_type_txt}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>-</InputLabel>
            <TextInput
              name="leave_details_type"
              disabled={true}
              value={data?.leave_details_type_txt || "-"}
            />
          </InputWrapper>
        </div>

        <div className="flex flex-row gap-3 justify-between pb-3">
          <InputWrapper customClass="w-[50%]">
            <InputLabel>inclusive date from</InputLabel>
            <TextInput
              type="text"
              name="from_date"
              disabled={true}
              value={data?.from_date_txt}
            />
          </InputWrapper>

          <InputWrapper customClass="w-[50%]">
            <InputLabel>inclusive date to</InputLabel>
            <TextInput
              type="text"
              name="to_date"
              disabled={true}
              value={data?.to_date_txt}
            />
          </InputWrapper>
        </div>

        <div className="pb-3">
          <InputWrapper>
            <InputLabel>specified leave details</InputLabel>
            <TextArea
              name="leave_details_specify"
              disabled={true}
              rows={10}
              value={data?.leave_details_specify}
            />
          </InputWrapper>
        </div>

        <div className="pb-3">
          <InputWrapper>
            <InputLabel>file attachment</InputLabel>
            <span
              className="text-blue-500 text-sm hover:underline cursor-pointer"
              onClick={() => setShowAttachment(!showAttachment)}
            >
              {data?.file_attachment
                ? "Click here to open file attached"
                : "No file attached"}
            </span>
          </InputWrapper>
        </div>

        {!notAllowedStatuses.includes(status) && isSuperAccount && (
          <div className="flex flex-row items-center justify-center gap-3">
            <Button
              type="submit"
              className="!w-[150px]"
              onClick={handleLeaveRequestStatus.bind(
                null,
                LEAVE_REQUEST_APPROVE_TYPE.approve
              )}
            >
              Approve
            </Button>
            <Button
              className="!w-[150px] bg-red-500 hover:bg-red-600"
              onClick={() => setIsDecline(true)}
            >
              Decline
            </Button>
          </div>
        )}

        {isOwnerFlg && (
          <div className="flex flex-row items-center justify-center gap-3 mt-2">
            {status === LEAVE_APPLICATION_STATUS.hrApproval && (
              <Button
                type="button"
                className="!w-[150px]"
                onClick={() =>
                  router.push("/edit-leave-request/" + leaveRequestId)
                }
              >
                Edit
              </Button>
            )}

            {!notAllowedStatuses.includes(status) && (
              <Button
                type="button"
                className="!w-[150px] bg-red-500 hover:bg-red-600"
                onClick={handleCancelLeaveRequest}
              >
                Cancel
              </Button>
            )}
          </div>
        )}

        {isDecline && (
          <DeclineDialog
            setDeclineReason={setDeclineReason}
            onConfirm={() => handleDeclineDialog(1)}
            onCancel={() => handleDeclineDialog(0)}
          />
        )}

        {showAttachment && (
          <ImageModal
            src={data?.file_attachment ?? data.file_attachment}
            onClose={() => setShowAttachment(false)}
          />
        )}
      </FormWrapper>
    </FeatureWrapper>
  );
}

export default ViewLeaveRequestFeature;
