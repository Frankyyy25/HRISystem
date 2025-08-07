import {
  ConfirmDialogProps,
  GetLeaveRequestsDetailsResponse,
} from "@/utils/types";

export type ListTableProps = {
  data: GetLeaveRequestsDetailsResponse["data"];
};

export interface DeclineDialogProps extends ConfirmDialogProps {
  declineReason?: string;
  setDeclineReason?: (value: string) => void;
}
