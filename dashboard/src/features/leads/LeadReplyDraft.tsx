import { useState, type FormEvent } from 'react'
import { Button } from '../../components/Button'
import { describeSendFollowUpError } from '../followUps/sendFollowUp'
import { useSendFollowUp } from '../followUps/useSendFollowUp'
import type { LeadDetails } from './leadsApi'

const fieldClassName = 'mt-2 block w-full rounded-lg border border-gray-200 bg-white px-3 py-3 text-black focus:border-navy'

type LeadReplyDraftProps = {
  lead: Pick<LeadDetails, 'id' | 'email' | 'draft_subject' | 'draft_body' | 'organizations'>
}

function SentMessage({ email }: { email: string }) {
  return (
    <p role="status" className="rounded border border-success bg-success-background px-4 py-3 text-success">
      Reply sent to {email}.
    </p>
  )
}

// What the lead would receive. The demo board is shared, so an edited reply stays in this browser.
function ReplyPreview({ email, subject, body }: { email: string; subject: string; body: string }) {
  return (
    <div role="status" className="rounded-xl border border-gray-200 bg-paper px-4 py-3">
      <p className="text-sm text-gray-600">Demo preview. Nothing was sent or saved.</p>
      <p className="mt-3 break-words">To: {email}</p>
      <p className="font-semibold break-words">{subject}</p>
      <p className="mt-3 break-words whitespace-pre-line">{body}</p>
    </div>
  )
}

// The AI's first reply, editable before sending. Edits live here until the drawer closes.
export function LeadReplyDraft({ lead }: LeadReplyDraftProps) {
  const [subject, setSubject] = useState(lead.draft_subject ?? '')
  const [body, setBody] = useState(lead.draft_body ?? '')
  const [isPreviewShown, setIsPreviewShown] = useState(false)
  const sendReply = useSendFollowUp()
  const isDemo = lead.organizations.is_demo

  if (lead.draft_subject === null || lead.draft_body === null) {
    return <p className="text-gray-600">The AI draft appears here once the lead is scored.</p>
  }

  function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (isDemo) {
      setIsPreviewShown(true)
      return
    }
    sendReply.mutate({ leadId: lead.id, subject, body })
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-5">
      <div>
        <label htmlFor={`reply-subject-${lead.id}`} className="block text-sm font-semibold">
          Subject
        </label>
        <input
          id={`reply-subject-${lead.id}`}
          type="text"
          required
          maxLength={150}
          value={subject}
          onChange={(event) => setSubject(event.target.value)}
          className={fieldClassName}
        />
      </div>
      <div>
        <label htmlFor={`reply-body-${lead.id}`} className="block text-sm font-semibold">
          Message
        </label>
        <textarea
          id={`reply-body-${lead.id}`}
          rows={10}
          required
          maxLength={5000}
          value={body}
          onChange={(event) => setBody(event.target.value)}
          className={fieldClassName}
        />
      </div>

      {sendReply.isError && (
        <p role="alert" className="rounded border border-error bg-error-background px-4 py-3 text-error">
          {describeSendFollowUpError(sendReply.error)}
        </p>
      )}
      {sendReply.isSuccess && <SentMessage email={lead.email} />}
      {isPreviewShown && <ReplyPreview email={lead.email} subject={subject} body={body} />}

      <Button type="submit" disabled={sendReply.isPending}>
        {isDemo ? 'Preview reply' : sendReply.isPending ? 'Sending...' : 'Send reply'}
      </Button>
    </form>
  )
}
